# Java / Node detection
if [ -d "/usr/lib/jvm/java-17-openjdk-amd64" ]; then
    export JAVA_HOME=/usr/lib/jvm/java-17-openjdk-amd64
elif [ -d "/usr/lib/jvm/default-java" ]; then
    export JAVA_HOME=/usr/lib/jvm/default-java
else
    export JAVA_HOME=$(dirname $(dirname $(readlink -f $(which java))))
fi

# Clean PATH and set Java path
export PATH=/usr/local/sbin:/usr/local/bin:/usr/sbin:/usr/bin:/sbin:/bin
export PATH=$JAVA_HOME/bin:$PATH

# Verify Java installation
echo "Verifying Java installation..."
if command -v java >/dev/null 2>&1; then
    echo "Java version: $(java -version 2>&1 | head -n 1)"
else
    echo "Java not found in PATH. Available Java installations:"
    ls -la /usr/lib/jvm/ || echo "No JVM directory found"
    exit 1
fi

# Verify Node.js installation
echo "Verifying Node.js installation..."
if command -v node >/dev/null 2>&1; then
    NODE_VERSION=$(node --version)
    echo "Node.js version: $NODE_VERSION"

    # Check if Node.js version is compatible with SonarCloud (>= 16)
    NODE_MAJOR_VERSION=$(echo $NODE_VERSION | sed 's/v\([0-9]*\).*/\1/')
    if [ "$NODE_MAJOR_VERSION" -ge 20 ]; then
        echo "Node.js version is compatible with SonarCloud (requires >= 20)"
    else
        echo "Node.js version $NODE_VERSION is NOT compatible with SonarCloud Scanner (requires >= 20)"
        echo "Available Node.js versions on system:"
        ls -la /usr/bin/node* 2>/dev/null || echo "No alternative Node.js versions found"
    fi
else
    echo "Node.js not found in PATH"
    ls -la /usr/bin/node* 2>/dev/null || echo "No Node.js installations found in /usr/bin/"
    ls -la /usr/local/bin/node* 2>/dev/null || echo "No Node.js installations found in /usr/local/bin/"

    echo "Checking Node.js repositories..."
    apt list --installed | grep -i node || echo "No Node.js packages installed via apt"
fi
