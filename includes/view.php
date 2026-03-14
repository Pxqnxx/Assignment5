<?php

function renderView($url, $data = []) {
    include TEMPLETES_DIR_ . $url . '.php';
}