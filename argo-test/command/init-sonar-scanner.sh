# SonarCloud Scanner
SONAR_TOKEN=
SONAR_SCANNER_VERSION=

SONAR_INSTALL_DIR="/opt/sonar-scanner"
SONAR_ZIP="sonar-scanner-cli-${SONAR_SCANNER_VERSION}.zip"
SONAR_URL="https://binaries.sonarsource.com/Distribution/sonar-scanner-cli/${SONAR_ZIP}"



######################################
# Sonar scanner (optional)
echo "Setting up SonarCloud Scanner..."

if command -v java >/dev/null 2>&1 && [ -n "${SONAR_TOKEN}" ]; then
  echo "Java is accessible and SONAR_TOKEN is set — installing SonarScanner to ${SONAR_INSTALL_DIR} ..."

  rm -rf "${SONAR_INSTALL_DIR}" /tmp/sonar-scanner-* || true
  mkdir -p /tmp /opt

  wget -q "${SONAR_URL}" -O "/tmp/${SONAR_ZIP}"
  unzip -q "/tmp/${SONAR_ZIP}" -d /tmp
  # /tmp/sonar-scanner-${SONAR_SCANNER_VERSION}
  mv "/tmp/sonar-scanner-${SONAR_SCANNER_VERSION}" "${SONAR_INSTALL_DIR}"
  rm -f "/tmp/${SONAR_ZIP}"

  # set permissions
  chmod -R 755 "${SONAR_INSTALL_DIR}"
  chmod +x "${SONAR_INSTALL_DIR}/bin/sonar-scanner" "${SONAR_INSTALL_DIR}/bin/sonar-scanner-debug" || true

  # add to PATH (priority)
  export PATH="${SONAR_INSTALL_DIR}/bin:${PATH}"

  echo ">>> sonar-scanner location: $(command -v sonar-scanner || echo 'not found')"
  sonar-scanner --version || { echo "WARN: sonar-scanner not runnable"; }
else
  echo "Skipping Sonar (Java missing or SONAR_TOKEN not set)."
fi



######################################
# Run SonarCloud analysis if token is available
echo "Running SonarCloud analysis..."

if sonar-scanner -Dsonar.login=$SONAR_TOKEN; then
    echo "SonarCloud analysis completed"
else
    echo "SonarCloud analysis failed"
fi
