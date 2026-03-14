#!/usr/bin/env bash
# Runs CI checks

echo "Starting CI checks..."

# Change to public_html/ci directory
cd "$(dirname "$0")"

# 1. Lint PHP
./ci-lint-php.sh

# 2. Start a temporary PHP server for smoke testing
echo "Starting temporary PHP server on port 8080..."
cd ..
php -S localhost:8080 public_html.php > /dev/null 2>&1 &
SERVER_PID=$!

# Wait for server to start
sleep 2

# 3. Run Smoke Tests
echo "Running smoke tests..."
./tests/smoke/smoke-tests.sh http://localhost:8080

# Stop server
echo "Stopping temporary PHP server..."
kill $SERVER_PID

echo "CI checks passed!"
