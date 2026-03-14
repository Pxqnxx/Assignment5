<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $db = getStudentById($email);
    if ($db && password_verify($password, $db['password'])) {
        $_SESSION['user'] = [
            'user_id' => $db['student_id'],
            'user_firstname' => $db['first_name'],
            'user_lastname' => $db['last_name']
        ];
        $unix_timestamp = time();
        $_SESSION['timestamp'] = $unix_timestamp;
        header('Location: home');
        exit();
    } else {
        renderView('login', ['title' => 'welcome to login']);
    }
} else {
    renderView('login', ['title' => 'welcome to login']);
}
