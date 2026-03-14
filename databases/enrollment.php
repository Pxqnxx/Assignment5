<?php

function insertEnrollment($course_id, $user_id) {
    $conn = getConnection();
    $sql = 'insert into enrollment (student_id, course_id, enrollment_date) values (?, ?, NOW())';
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ii', $user_id, $course_id);
    $stmt->execute();

    return $stmt->affected_rows > 0;
}

function isEnrolled($course_id, $user_id) {
    $conn = getConnection();
    $sql = 'select * from enrollment where student_id = ? and course_id = ?';
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ii', $user_id, $course_id);
    $stmt->execute();

    if ($stmt->get_result()->num_rows > 0) {
        return false;
    } else {
        return true;
    }
}

function deleteCourseByCourseId($course_id, $user_id) {
    $conn = getConnection();
    $sql = 'delete from enrollment where course_id = ? and student_id = ?';
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ii', $course_id, $user_id);
    $stmt->execute();
    return $stmt->affected_rows > 0;
}

function checkEnrollment($user_id,$course_id){
    $conn = getConnection();
    $sql = 'select * from enrollment where student_id = ? and course_id = ?';
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ii',$user_id,$course_id);
    $stmt->execute();
    return $stmt->get_result()->num_rows > 0;
}