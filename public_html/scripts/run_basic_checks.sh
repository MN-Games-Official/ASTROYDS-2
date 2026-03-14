#!/usr/bin/env bash

# Helper script to run basic checks
echo "Running basic checks..."
cd "$(dirname "$0")/.."

./ci/ci-checks.sh

echo "Finished basic checks."