<?php

if (!isset($_SESSION['user'])) {
    header('Location: /login');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!isset($_POST['course_id'])) {
        header('Location: /courses');
        exit();
    }
    $course_id = $_POST['course_id'] ?? '';
    $student_id = $_SESSION['user']['user_id'];

    if (isEnrolled($course_id, $student_id)) {
        if (insertEnrollment($course_id, $student_id)) {
        header('Location: /courses');
        exit();
        }
    } else {
        header('Location: /courses');
        exit();
    }

    

    header('Location: /courses');
    exit();
} else {
    header('Location: /courses');
    exit();
}
