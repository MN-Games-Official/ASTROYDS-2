#!/usr/bin/env bash

# Exit on first error
set -e

echo "Running PHP lint checks on all .php files..."

find ../.. -name "*.php" -type f -print0 | xargs -0 -n1 php -l > /dev/null

echo "All PHP files passed linting."
