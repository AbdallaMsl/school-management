<?php
// All Classes
function getAllClasses($conn){
    $sql = "SELECT * FROM class";
    $stmt = $conn->prepare($sql);
    $stmt->execute();

    if($stmt->rowcount() >= 1){
        $classes = $stmt->fetchAll();
        return $classes;
    }else {
        return 0;
    }
}

// Get Class by ID
function getClassById($class_id,$conn){
    $sql = "SELECT * FROM class
            WHERE class_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$class_id]);

    if($stmt->rowcount() >= 1){
        $class = $stmt->fetch();
        return $class;
    }else {
        return 0;
    }
}


// Delete

function removeClass($id, $conn){
    $sql = "DELETE FROM class
            WHERE class_id = ?";
    $stmt = $conn->prepare($sql);
    $re  = $stmt->execute([$id]);

    if($re){
        return 1;
    }else {
        return 0;
    }
}


// Join Table class with grade and section


function getGradeSectionByClassID($class_id,$conn){
    $sql = "SELECT * FROM class 
            JOIN grades ON class.grade = grades.grade_id
            JOIN section ON class.section = section.section_id
            WHERE class_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$class_id]); 

    if ($stmt->rowCount() == 1) {
     $class = $stmt->fetch();
     return $class;
     }else {
        return 0;
        }       
}


function getStudentByGradeSectionID($grade_id, $section_id, $con){
    $sql = "SELECT * FROM students WHERE grade = ? AND section = ?";
    $stmt = $con->prepare($sql);
    $stmt->execute([$grade_id, $section_id]);

     if ($stmt->rowCount() == 1) {
     $student = $stmt->fetch();
     return $student;
     }else {
        return 0;
        }
}