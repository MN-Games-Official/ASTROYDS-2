#!/usr/bin/env bash

# Smoke tests to ensure the server is responding and core features work

BASE_URL=${1:-"http://localhost:8000"}

echo "Running smoke tests against $BASE_URL..."

check_page() {
    URL="$BASE_URL$1"
    EXPECTED_STRING=$2
    HTTP_CODE=$(curl -s -o /dev/null -w "%{http_code}" "$URL")

    if [ "$HTTP_CODE" -eq 200 ]; then
        CONTENT=$(curl -s "$URL")
        if echo "$CONTENT" | grep -q "$EXPECTED_STRING"; then
            echo "[PASS] $1 returned 200 and contained expected string: '$EXPECTED_STRING'"
            return 0
        else
            echo "[FAIL] $1 returned 200 but did NOT contain expected string: '$EXPECTED_STRING'"
            return 1
        fi
    else
        echo "[FAIL] $1 returned $HTTP_CODE (expected 200)"
        return 1
    fi
}

check_404() {
    URL="$BASE_URL$1"
    HTTP_CODE=$(curl -s -o /dev/null -w "%{http_code}" "$URL")

    if [ "$HTTP_CODE" -eq 404 ]; then
        echo "[PASS] $1 returned 404"
        return 0
    else
        echo "[FAIL] $1 returned $HTTP_CODE (expected 404)"
        return 1
    fi
}

check_contact_endpoint() {
    URL="$BASE_URL/src/php/contact-endpoint.php"

    # Needs valid CSRF for full test, so we'll just test a bad request (403 Forbidden since missing CSRF, or 400 Bad Request if missing fields)
    HTTP_CODE=$(curl -X POST -s -o /dev/null -w "%{http_code}" -d "name=Test&email=test@example.com&message=Hello" "$URL")

    if [ "$HTTP_CODE" -eq 403 ] || [ "$HTTP_CODE" -eq 400 ]; then
        echo "[PASS] Contact endpoint correctly rejected invalid POST with code $HTTP_CODE"
        return 0
    else
        echo "[FAIL] Contact endpoint returned $HTTP_CODE (expected 400 or 403)"
        return 1
    fi
}

FAILS=0

check_page "/" "Astroyds" || FAILS=$((FAILS+1))
check_page "/about.php" "About Astroyds" || FAILS=$((FAILS+1))
check_page "/companies/index.php" "IDLE" || FAILS=$((FAILS+1))
check_page "/contact.php" "Contact" || FAILS=$((FAILS+1))
check_page "/safety.php" "Safety" || FAILS=$((FAILS+1))
check_page "/privacy.php" "Privacy" || FAILS=$((FAILS+1))
check_page "/terms.php" "Terms" || FAILS=$((FAILS+1))
check_404 "/non-existent-page-12345" || FAILS=$((FAILS+1))
check_contact_endpoint || FAILS=$((FAILS+1))

if [ $FAILS -eq 0 ]; then
    echo "All smoke tests passed!"
    exit 0
else
    echo "$FAILS smoke tests failed."
    exit 1
fi
