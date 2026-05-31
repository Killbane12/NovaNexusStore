<?php
/**
 * Dev-only login redirect test stub.
 * POST email/password — redirects with credentials in query string (insecure; for local testing only).
 */
header('Location: ../../login.html?email=' . urlencode($_POST['email'] ?? '') . '&password=' . urlencode($_POST['password'] ?? ''));
