######################################
# ENV (you can override via -e ...)
######################################
export DB_CONNECTION="${DB_CONNECTION:-mysql}"
export DB_HOST="${DB_HOST:-127.0.0.1}"
export DB_PORT="${DB_PORT:-3306}"
export DB_DATABASE="${DB_DATABASE:-test_xbluebird-delivery}"
export DB_USERNAME="${DB_USERNAME:-test_bluebird-delivery_user}"
export DB_PASSWORD="${DB_PASSWORD:-test_bluebird-delivery_pwd}"
export MYSQL_ROOT_PASSWORD="${MYSQL_ROOT_PASSWORD:-root}"



######################################
# MySQL: init data dir + start + one-shot seed
######################################
MYSQL_SOCKET="/var/run/mysqld/mysqld.sock"
MYSQL_PID="/var/run/mysqld/mysqld.pid"
MYSQL_LOG="/var/log/mysql/error.log"
MYSQL_FILES_DIR="/var/lib/mysql-files"
MYSQL_KEYRING_DIR="/var/lib/mysql-keyring"

echo ">>> Preparing MySQL directories..."
mkdir -p /var/run/mysqld /var/log/mysql /var/lib/mysql \
         "${MYSQL_FILES_DIR}" "${MYSQL_KEYRING_DIR}"

if id -u mysql >/dev/null 2>&1; then
  chown -R mysql:mysql /var/run/mysqld /var/log/mysql /var/lib/mysql \
        "${MYSQL_FILES_DIR}" "${MYSQL_KEYRING_DIR}"
fi
chmod 755 /var/run/mysqld /var/lib/mysql
chmod 750 "${MYSQL_FILES_DIR}"
chmod 700 "${MYSQL_KEYRING_DIR}"

# Initialize data dir if first run
if [ ! -d "/var/lib/mysql/mysql" ]; then
  echo ">>> Initializing MySQL data directory (insecure)..."
  mysqld --initialize-insecure \
    --user="$(id -u mysql >/dev/null 2>&1 && echo mysql || echo root)" \
    --datadir=/var/lib/mysql
fi

start_mysqld_direct() {
  local run_user="mysql"
  if ! id -u mysql >/dev/null 2>&1; then run_user="root"; fi
  echo ">>> Starting mysqld (daemonize)..."
  mysqld \
    --user="${run_user}" \
    --datadir=/var/lib/mysql \
    --socket="${MYSQL_SOCKET}" \
    --pid-file="${MYSQL_PID}" \
    --log-error="${MYSQL_LOG}" \
    --bind-address=127.0.0.1 \
    --port="${DB_PORT}" \
    --secure-file-priv="${MYSQL_FILES_DIR}" \
    --daemonize
}

echo ">>> Starting MySQL..."
if command -v service >/dev/null 2>&1; then
  service mysql start 2>/dev/null || service mariadb start 2>/dev/null || start_mysqld_direct
else
  start_mysqld_direct
fi

echo ">>> Waiting for MySQL (socket)..."
for i in {1..60}; do
    if mysqladmin --socket="${MYSQL_SOCKET}" -uroot ping >/dev/null 2>&1; then
        echo "MySQL is up (socket)."
        break
    fi
    echo "  ... ($i/60) waiting"
    sleep 1

    if [ "$i" -eq 60 ]; then
        echo "ERROR: MySQL failed to respond after 60s."
        [ -f "${MYSQL_LOG}" ] && tail -n 100 "${MYSQL_LOG}" || true
        exit 1
    fi
done

# One-shot seed if not yet done
INIT_MARKER="/var/lib/mysql/.initialized"
if [ ! -f "$INIT_MARKER" ]; then
    echo ">>> First-time MySQL initialization (set root pw, create DB/user)..."

    if mysql -uroot --socket="${MYSQL_SOCKET}" -e "SELECT 1" >/dev/null 2>&1; then
        mysql -uroot --socket="${MYSQL_SOCKET}" \
        -e "ALTER USER 'root'@'localhost' IDENTIFIED WITH mysql_native_password BY '${MYSQL_ROOT_PASSWORD}'; FLUSH PRIVILEGES;" \
        || mysql -uroot --socket="${MYSQL_SOCKET}" \
        -e "ALTER USER 'root'@'localhost' IDENTIFIED WITH caching_sha2_password BY '${MYSQL_ROOT_PASSWORD}'; FLUSH PRIVILEGES;" \
        || true

        mysql -uroot --socket="${MYSQL_SOCKET}" \
        -e "SELECT user,host,plugin FROM mysql.user WHERE user='root' AND host='localhost';" || true
    else
        echo "WARN: cannot connect via socket as root; continuing..."
    fi

    mysql --protocol=TCP -uroot -p"${MYSQL_ROOT_PASSWORD}" \
        -e "CREATE DATABASE IF NOT EXISTS \`${DB_DATABASE}\`;"
    mysql --protocol=TCP -uroot -p"${MYSQL_ROOT_PASSWORD}" \
        -e "CREATE USER IF NOT EXISTS '${DB_USERNAME}'@'%' IDENTIFIED BY '${DB_PASSWORD}';"
    mysql --protocol=TCP -uroot -p"${MYSQL_ROOT_PASSWORD}" \
        -e "GRANT ALL PRIVILEGES ON \`${DB_DATABASE}\`.* TO '${DB_USERNAME}'@'%'; FLUSH PRIVILEGES;"

    touch "$INIT_MARKER"
    echo ">>> MySQL init done."
else
    echo ">>> MySQL already initialized; skipping seed."
fi

# Quick connectivity check with app user (TCP)
echo ">>> Verifying DB user connectivity (TCP)..."
mysql --protocol=TCP -u"${DB_USERNAME}" -p"${DB_PASSWORD}" -e "SELECT 1;" "${DB_DATABASE}"
