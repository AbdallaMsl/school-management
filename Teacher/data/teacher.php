<?php

// Get Teacher by ID
function getTeachersById($teacher_id,$conn){
    $sql = "SELECT * FROM teachers
            WHERE teacher_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$teacher_id]);

    if($stmt->rowcount() >= 1){
        $teacher = $stmt->fetch();
        return $teacher;
    }else {
        return 0;
    }
}

// All Teachers
function getAllTeachers($conn){
    $sql = "SELECT * FROM teachers";
    $stmt = $conn->prepare($sql);
    $stmt->execute();

    if($stmt->rowcount() >= 1){
        $teachers = $stmt->fetchAll();
        return $teachers;
    }else {
        return 0;
    }
}

// Check if the username is unique
function unameIsUnique($uname, $conn, $teacher_id=0){
    $sql = "SELECT username, teacher_id FROM teachers
            WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$uname]);
    if($teacher_id == 0){
        if($stmt->rowcount() >= 1){
            return 0;
        }else {
            return 1;
        }
    }else{
        if($stmt->rowcount() >= 1){
            $teacher = $stmt->fetch();
            if($teacher['teacher_id'] == $teacher_id){
                return 1;
            }else return 0;
        }else {
            return 1;
        }
    }
    
}

// Delete

function removeTeacher($id, $conn){
    $sql = "DELETE FROM teachers
            WHERE teacher_id = ?";
    $stmt = $conn->prepare($sql);
    $re  = $stmt->execute([$id]);

    if($re){
        return 1;
    }else {
        return 0;
    }
}

// Search Teachers

function searchTeachers($key, $conn){
    $key = "%{$key}%";
    $sql = "SELECT * FROM teachers
            WHERE teacher_id LIKE ? 
            OR fname LIKE ?
            OR lname LIKE ?
            OR employee_number LIKE ?
            OR date_of_birth LIKE ?
            OR phone_number LIKE ?
            OR qualification LIKE ?
            OR email_address LIKE ?
            OR address LIKE ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$key, $key, $key, $key, $key, $key, $key, $key, $key]);

    if($stmt->rowcount() >= 1){
        $teachers = $stmt->fetchALL();
        return $teachers;
    }else {
        return 0;
    }
}