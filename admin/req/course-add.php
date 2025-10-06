<?php
session_start();
if (
    isset($_SESSION['admin_id']) &&
    isset($_SESSION['role'])
) {

    if ($_SESSION['role'] == "Admin") {
            if(isset($_POST['course']) &&
            isset($_POST['course_code'])    &&
            isset($_POST['grade'])){

        include("../../DB_connection.php");
        include("../data/subject.php");
        
        $course = $_POST['course'];
        $course_code = $_POST['course_code'];
        $grade = $_POST['grade'];


            $data = 'course='.$course.'&course_code='.$course_code;
            if (empty($course)) {
                $em = "Course is required";
                header("Location: ../course-add.php?error=$em&$data");
                exit;
            } else if (empty($course_code)) {
                $em = "Course code is required";
                header("Location: ../course-add.php?error=$em&$data");
                exit;
            }else {
                // check if the course already exists
                    $sql_check = "SELECT * FROM subjects 
                      WHERE subject_code=? AND grade=?";
                    $stmt_check = $conn->prepare($sql_check);
                    $stmt_check->execute([$course_code, $grade]);
                if ($stmt_check->rowCount() > 0) {
                        $em  = "The course already exists";
                     header("Location: ../course-add.php?error=$em&$data");
                     exit;
                    }else {

                $sql = "INSERT INTO subjects(subject, subject_code, grade)
                        VALUES(?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->execute([$course, $course_code, $grade]);
                $sm = "New Course added successfully";
                header("Location: ../course-add.php?success=$sm");
                exit;
            }

        }

        } else {
            $em = "An error Occurred";
            header("Location: ../course-add.php?error=$em");
            exit;
        }
  } else {
        header("Location: ../../logout.php");
        exit;
 }
} else {
        header("Location: ../../logout.php");
        exit;
}
