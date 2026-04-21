#!/bin/bash
set -euo pipefail

# Codecov configuration
CODECOV_TOKEN="${CODECOV_TOKEN:}"
CODECOV_URL="https://codecov.io/bash"
CODECOV_UPLOADER_URL="https://uploader.codecov.io/latest/linux/codecov"

######################################
# Check required dependencies
######################################
echo "Checking dependencies for Codecov uploader..."

# Check if curl is available
if ! command -v curl >/dev/null 2>&1; then
    echo "ERROR: curl is required but not installed. Installing..."
    apt-get update && apt-get install -y curl
fi

# Check if we're in Docker/headless environment
IS_DOCKER_ENV=false
if [ -f /.dockerenv ] || grep -q 'docker\|lxc' /proc/1/cgroup 2>/dev/null; then
    IS_DOCKER_ENV=true
    echo "Detected Docker environment - skipping GPG verification"
fi

######################################
# Codecov uploader setup
######################################
echo "Setting up Codecov uploader..."

# Try new uploader first (recommended), fallback to bash script
echo "Attempting to download Codecov CLI uploader..."
if curl -fsSL "$CODECOV_UPLOADER_URL" -o codecov && chmod +x codecov; then
    echo "Using Codecov CLI uploader"
    UPLOADER_TYPE="cli"
else
    echo "CLI uploader failed, downloading bash uploader..."
    if ! curl -fsSL "$CODECOV_URL" -o codecov.sh; then
        echo "ERROR: Failed to download Codecov uploader"
        exit 1
    fi
    chmod +x codecov.sh

    # Only verify GPG in non-Docker environments
    if [ "$IS_DOCKER_ENV" = false ]; then
        echo "Verifying GPG signature..."
        if command -v gpg >/dev/null 2>&1; then
            curl -fsSL https://keybase.io/codecovsecurity/pgp_keys.asc | gpg --no-default-keyring --keyring trustedkeys.gpg --import 2>/dev/null || echo "WARN: GPG import failed"
            curl -fsSL https://codecov.io/bash.sig | gpg --no-default-keyring --keyring trustedkeys.gpg --verify - codecov.sh 2>/dev/null || echo "WARN: GPG verification failed"
        else
            echo "WARN: GPG not available, skipping signature verification"
        fi
    fi

    UPLOADER_TYPE="bash"
fi

######################################
# Upload coverage to Codecov
######################################
echo "Uploading coverage to Codecov..."

# Check for coverage file
if [ ! -f "coverage.xml" ]; then
    echo "ERROR: coverage.xml not found. Make sure tests generate coverage report."
    echo "Current directory: $(pwd)"
    echo "Available files: $(ls -la | grep -E '\.(xml|clover)$' || echo 'No coverage files found')"
    exit 1
fi

echo "Found coverage.xml ($(stat -c%s coverage.xml 2>/dev/null || stat -f%z coverage.xml 2>/dev/null || echo '?') bytes)"

# Upload based on uploader type
upload_success=false

if [ "$UPLOADER_TYPE" = "cli" ]; then
    echo "Using CLI uploader..."
    if [ -n "$CODECOV_TOKEN" ]; then
        ./codecov -t "$CODECOV_TOKEN" -f coverage.xml && upload_success=true
    else
        ./codecov -f coverage.xml && upload_success=true
    fi
else
    echo "Using bash uploader..."
    if [ -n "$CODECOV_TOKEN" ]; then
        ./codecov.sh -t "$CODECOV_TOKEN" -f coverage.xml && upload_success=true
    else
        ./codecov.sh -f coverage.xml && upload_success=true
    fi
fi

# Check upload result
if [ "$upload_success" = true ]; then
    echo "✅ Coverage successfully uploaded to Codecov"
else
    echo "❌ Failed to upload coverage to Codecov"

    # Debug information
    echo "Debug information:"
    echo "- Working directory: $(pwd)"
    echo "- Coverage file size: $(stat -c%s coverage.xml 2>/dev/null || stat -f%z coverage.xml 2>/dev/null || echo 'unknown')"
    echo "- CODECOV_TOKEN set: $([ -n "$CODECOV_TOKEN" ] && echo 'yes' || echo 'no')"
    echo "- Network connectivity: $(curl -s --max-time 5 https://codecov.io >/dev/null && echo 'ok' || echo 'failed')"

    # Don't exit with error in CI to avoid breaking the build
    if [ "${CI:-}" = "true" ] || [ "${GITHUB_ACTIONS:-}" = "true" ]; then
        echo "WARN: Continuing despite upload failure in CI environment"
    else
        exit 1
    fi
fi

######################################
# Cleanup
######################################
echo "Cleaning up temporary files..."
rm -f codecov codecov.sh trustedkeys.gpg 2>/dev/null || true

echo "Codecov upload process completed"
