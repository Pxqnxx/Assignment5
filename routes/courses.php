<?php

if(!isset($_SESSION['user'])){
    header("Location: /login");
}

renderView('courses', ['title' => 'courses']);
