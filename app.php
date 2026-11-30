<?php
declare(strict_types=1);
if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_strict_mode', '1');
    session_start();
}
date_default_timezone_set('Africa/Addis_Ababa');
define('APP_NAME', 'National Online Examination System');
define('BASE_URL', '/NationalExam');
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
