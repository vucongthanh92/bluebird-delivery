#!/usr/bin/env bash
set -e
echo "Installing Redis from binary..."

# Update package lists first
apt-get update

# Install build dependencies and wget
apt-get install -y --no-install-recommends \
    wget \
    build-essential \
    gcc \
    make \
    libc6-dev

# Download and install Redis binary
REDIS_VERSION="7.0.15"
cd /tmp
wget http://download.redis.io/releases/redis-${REDIS_VERSION}.tar.gz
tar xzf redis-${REDIS_VERSION}.tar.gz
cd redis-${REDIS_VERSION}
make
make install

# Create Redis user and directories
useradd --system --home /var/lib/redis --shell /bin/false redis || true
mkdir -p /var/lib/redis /var/log/redis /etc/redis /var/run/redis
chown redis:redis /var/lib/redis /var/log/redis /var/run/redis

# Create Redis configuration
cat > /etc/redis/redis.conf << 'EOF'
bind 0.0.0.0
port 6379
daemonize no
supervised no
pidfile /var/run/redis/redis-server.pid
loglevel notice
logfile /var/log/redis/redis-server.log
dir /var/lib/redis
protected-mode no
tcp-keepalive 60
timeout 0
EOF

# Clean up build dependencies and temp files
cd /
rm -rf /tmp/redis-${REDIS_VERSION}*
apt-get purge -y build-essential gcc make libc6-dev
apt-get autoremove -y
apt-get clean
rm -rf /var/lib/apt/lists/*

echo "Redis binary installation completed"

# Start Redis
echo "Starting Redis..."
redis-server /etc/redis/redis.conf &
sleep 2

# Test Redis
if redis-cli ping; then
    echo "✓ Redis is working correctly"
else
    echo "✗ Redis failed to start"
    exit 1
fi

######################################
# Test Redis connection
######################################
echo ">>> Testing Redis connection..."
SPLIT_REDIS_HOST=127.0.0.1
SPLIT_REDIS_PORT=6379

# Check if redis-cli is available
if command -v redis-cli >/dev/null 2>&1; then
    # Test Redis connection with ping
    if redis-cli -h "$SPLIT_REDIS_HOST" -p "$SPLIT_REDIS_PORT" ping >/dev/null 2>&1; then
        echo ">>> Redis connection successful at ${SPLIT_REDIS_HOST}:${SPLIT_REDIS_PORT}"
    else
        echo "ERROR: Cannot connect to Redis at ${SPLIT_REDIS_HOST}:${SPLIT_REDIS_PORT}"
        exit 1
    fi
else
    echo "WARNING: redis-cli not found, skipping Redis connection test"
fi
