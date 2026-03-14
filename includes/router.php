<?php 

const index_home = 'login';

function normalizePath($url) {
    $url = strtok($url, '?');
    $url = trim($url, '/');

    return $url == '' ? index_home : $url;
}

function getPath($url){
    return ROUTES_DIR_ . $url . '.php';
}

function dispatch($url, $method) {
    $url = normalizePath($url);
    $url = getPath($url);

    if (file_exists($url)) {
        include $url;
    } else {
        http_response_code('404');
        echo 'page not found';
    }
}

# /home get
# home
# routes/home.php