<?php

if (!isset($_SESSION['user'])) {
    header('Location: /login');
    exit();
}

if (!isset($_GET['course_id'])) {
    header('Location: /students');
    exit();
}

$delete = $_GET['course_id'];
$user_id = $_SESSION['user']['user_id'];

if (deleteCourseByCourseId($delete, $user_id)) {
    header('Location: /students');
    exit();
} else {
    header('Location: /students');
    exit();
}
