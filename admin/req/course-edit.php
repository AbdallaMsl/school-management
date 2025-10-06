<?php
session_start();
if (
    isset($_SESSION['admin_id']) &&
    isset($_SESSION['role'])
) {

    if ($_SESSION['role'] == "Admin") {


        if (
            isset($_POST["course"])     &&
            isset($_POST["course_code"])&&
            isset($_POST["subject_id"])&&
            isset($_POST["grade"])) {

            include("../../DB_connection.php");
            include("../data/subject.php");

            $course = $_POST['course'];
            $course_code = $_POST['course_code'];
            $subject_id = $_POST['subject_id'];
            $grade = $_POST['grade'];
   

            $data = 'subject_id='.$subject_id;

            if (empty($course)) {
                $em = "Course is required";
                header("Location: ../course-edit.php?error=$em&$data");
                exit;
            } else if (empty($course_code)) {
                $em = "Course code is required";
                header("Location: ../course-edit.php?error=$em&$data");
                exit;
            }else {
                // check if the course already exists
                    $sql_check = "SELECT * FROM subjects 
                      WHERE subject_code=? AND grade=?";
                    $stmt_check = $conn->prepare($sql_check);
                    $stmt_check->execute([$course_code, $grade]);
                if ($stmt_check->rowCount() > 0) {
                        $em  = "The course already exists";
                     header("Location: ../course-edit.php?error=$em&$data");
                     exit;
                    }else {
               $sql = "UPDATE subjects SET 
                        subject = ?, subject_code= ?, grade= ?
                        WHERE subject_id = ?";

                        $stmt = $conn->prepare($sql);
                        $stmt->execute([$course, $course_code, $grade, $subject_id]);
                        $sm = "Successfully updated!";
                        header("Location: ../course-edit.php?success=$sm&$data");
                        exit;
                    }
            }



        } else {
            $em = "An error Occurred";
            header("Location: ../course-edit.php?error=$em");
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
