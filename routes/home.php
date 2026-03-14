<?php 

if(isset($_SESSION['user'])){
    $name = $_SESSION['user']['user_firstname'] . ' '. $_SESSION['user']['user_lastname'];
    renderView('home', ['name' => $name]);
}
else{
    header('Location: /login');
    exit();
}


