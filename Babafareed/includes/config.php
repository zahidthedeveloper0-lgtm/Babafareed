<?php
// ============================================================
// Baba Fareed Restaurant — Central Configuration
// ★ THIS IS THE ONLY FILE TO EDIT WHEN DEPLOYING TO PRODUCTION
// ============================================================

// --- Database ---
define('DB_HOST', 'localhost');
define('DB_NAME', 'baba_fareed');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// --- Site ---
define('SITE_URL',  'http://localhost/Babafareed');   // No trailing slash
define('SITE_NAME', 'Baba Fareed Restaurant');

// --- Restaurant Info ---
define('RESTAURANT_PHONE',   '0313 3377848');
define('RESTAURANT_ADDRESS', 'Main 2 Minute Chowrangi, Near MYM Hospital, Sector 5-B-2 North Karachi Twp, Karachi');
define('OPENING_HOURS',      '7:00 PM – 2:00 AM');

// --- Upload Paths ---
define('UPLOAD_DIR',     __DIR__ . '/../uploads/');
define('UPLOAD_URL',     SITE_URL . '/uploads/');
define('MAX_UPLOAD_MB',  2);

// --- Session ---
define('SESSION_NAME', 'bfr_session');
