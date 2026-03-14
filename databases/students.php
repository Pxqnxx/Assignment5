<?php 

function getStudentById($email){
    $conn = getConnection();
    $sql = 'select * from students where email = ?';

    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s', $email);
    $stmt->execute();
     
    return $stmt->get_result()->fetch_assoc();
}

function getMyCourseById($user_id){
    $conn = getConnection();
    $sql = 'select courses.*, enrollment.enrollment_date from enrollment 
            join students on enrollment.student_id = students.student_id
            join courses on enrollment.course_id = courses.course_id 
            where students.student_id = ?';

    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $user_id);
    $stmt->execute();

    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function getDetailStudentById($sid) {
    $conn = getConnection();
    $sql = 'select * from students where student_id = ?';
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $sid);
    $stmt->execute();

    return $stmt->get_result()->fetch_assoc();
}

function password(){
    $password = "123";
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    $conn = getConnection();

    $sql = 'UPDATE students SET password = "' . $password_hash . '" WHERE email = "bob.smith@example.com"';

    $stmt = $conn->prepare($sql);
    $stmt->execute();
}
