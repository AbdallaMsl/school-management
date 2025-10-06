<?php

// Get Teachers by ID
function getStudentsById($student_id,$conn){
    $sql = "SELECT * FROM students
            WHERE student_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$student_id]);

    if($stmt->rowcount() >= 1){
        $student = $stmt->fetch();
        return $student;
    }else {
        return 0;
    }
}

// All Students
function getAllStudents($conn){
    $sql = "SELECT * FROM students";
    $stmt = $conn->prepare($sql);
    $stmt->execute();

    if($stmt->rowcount() >= 1){
        $students = $stmt->fetchAll();
        return $students;
    }else {
        return 0;
    }
}

// Check if the username is unique
function unameIsUnique($uname, $conn, $student_id=0){
    $sql = "SELECT username, student_id FROM students
            WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$uname]);
    if($student_id == 0){
        if($stmt->rowcount() >= 1){
            return 0;
        }else {
            return 1;
        }
    }else{
        if($stmt->rowcount() >= 1){
            $student = $stmt->fetch();
            if($student['student_id'] == $student_id){
                return 1;
            }else return 0;
        }else {
            return 1;
        }
    }
    
}


// Delete

function removeStudent($id, $conn){
    $sql = "DELETE FROM students
            WHERE student_id = ?";
    $stmt = $conn->prepare($sql);
    $re  = $stmt->execute([$id]);

    if($re){
        return 1;
    }else {
        return 0;
    }
}


// Search Students

function searchStudents($key, $conn){
    $key = "%{$key}%";
    $sql = "SELECT * FROM students
            WHERE student_id LIKE ? 
            OR fname LIKE ?
            OR lname LIKE ?
            OR username LIKE ?
            OR email_address LIKE ?
            OR address LIKE ?
            OR date_of_birth LIKE ?
            OR gender LIKE ?
            OR parent_fname LIKE ?
            OR parent_lname LIKE ?
            OR parent_phone_number LIKE ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$key, $key, $key, $key, $key, $key, $key, $key, $key, $key, $key]);

    if($stmt->rowcount() >= 1){
        $students = $stmt->fetchALL();
        return $students;
    }else {
        return 0;
    }
}