<?php
ob_start();
date_default_timezone_set('Asia/Jakarta');

// db info
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_cinema";

// error handling
set_error_handler(function ($severity, $message, $file, $line) {
    if (!(error_reporting() & $severity)) {
        return;
    }
    throw new ErrorException($message, 0, $severity, $file, $line);
});

set_exception_handler(function ($e) {
    if (ob_get_length()) ob_clean();

    $err_msg = $e->getMessage();
    $err_file = $e->getFile();
    $err_line = $e->getLine();
    $err_trace = $e->getTraceAsString();

    $error_page = dirname(__DIR__) . '/error.php';

    if (file_exists($error_page)) {
        include $error_page;
    } else {
        echo "<h2 style='color:red;'>CRITICAL SYSTEM FAILURE</h2>";
        echo "<b>Message:</b> $err_msg <br> <b>File:</b> $err_file (Line $err_line)";
    }
    exit;
});

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// connect to db
$conn = new mysqli($host, $user, $pass, $db);
