<?php

$localName = 'localhost';
$name = 'work5';
$password = '1234';
$db = 'enrollment';

$conn = new mysqli($localName, $name, $password, $db);

function getConnection() {
    global $conn;
    if ($conn->connect_error) {
        die('Connect Failed ' . $conn->connect_error);
    }
    return $conn;
}

require_once DATABASES_DIR_ . 'students.php';
require_once DATABASES_DIR_ . 'courses.php';
require_once DATABASES_DIR_ . 'enrollment.php';