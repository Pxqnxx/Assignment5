<?php

function getCourses(){
    $conn = getConnection();
    $sql = 'select * from courses';
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

