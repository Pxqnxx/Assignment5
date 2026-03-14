<?php

if (!isset($_SESSION['user'])) {
    header('Location: /login');
}
renderView('students', ['title' => 'student']);