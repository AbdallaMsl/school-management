<?php
session_start();
if (
    isset($_SESSION['admin_id']) &&
    isset($_SESSION['role'])
) {

    if ($_SESSION['role'] == "Admin") {


        if (
            isset($_POST["grade_id"])     &&
            isset($_POST["grade"])     &&
            isset($_POST["grade_code"])) {

            include("../../DB_connection.php");


            $grade_id = $_POST['grade_id'];
            $grade = $_POST['grade'];
            $grade_code = $_POST['grade_code'];



            
            $data = 'grade_id='.$grade_id;

            if (empty($grade)) {
                $em = "Grade is required";
                header("Location: ../grade-edit.php?error=$em&$data");
                exit;
            } else if (empty($grade_code)) {
                $em = "Grade code is required";
                header("Location: ../grade-edit.php?error=$em&$data");
                exit;
            }else {
               $sql = "UPDATE grades SET grade =?, grade_code=?
                        WHERE grade_id = ?";

                        $stmt = $conn->prepare($sql);
                        $stmt->execute([$grade, $grade_code, $grade_id]);
                        $sm = "Grade successfully updated!";
                        header("Location: ../grade-edit.php?success=$sm&$data");
                        exit;
            }



        } else {
            $em = "An error Occurred";
            header("Location: ../grade-edit.php?error=$em");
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
