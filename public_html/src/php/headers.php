<?php
// Set common security headers
function setSecurityHeaders() {
    // Basic CSP (can be customized further)
    $csp = "default-src 'self'; script-src 'self' https://cdn.tailwindcss.com 'unsafe-inline' https://www.clarity.ms; style-src 'self' 'unsafe-inline'; img-src 'self' data: https://www.clarity.ms; connect-src 'self' https://www.clarity.ms;";
    header("Content-Security-Policy: $csp");

    // X-Frame-Options: SAMEORIGIN
    header('X-Frame-Options: SAMEORIGIN');

    // X-Content-Type-Options: nosniff
    header('X-Content-Type-Options: nosniff');

    // Referrer-Policy: strict-origin-when-cross-origin
    header('Referrer-Policy: strict-origin-when-cross-origin');

    // Strict-Transport-Security: HSTS enabled in production
    // Enable this when HTTPS is configured:
    // header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
}
