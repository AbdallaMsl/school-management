<?php
session_start();
if (
    isset($_SESSION['r_user_id']) &&
    isset($_SESSION['role'])
) {

    if ($_SESSION['role'] == "Registrar Office") {


        if (
            isset($_POST["r_user_pass"]) &&
            isset($_POST["new_pass"])   &&
            isset($_POST["c_new_pass"]) &&
            isset($_POST["student_id"])) {

            include("../../DB_connection.php");
            include("../data/registrar.php");

            $r_user_pass = $_POST['r_user_pass'];
            $new_pass = $_POST['new_pass'];
            $c_new_pass = $_POST['c_new_pass'];
            $student_id = $_POST['student_id'];
            $id = $_SESSION['r_user_id'];


            $data = 'student_id='.$student_id.'#change_password';
            if (empty($r_user_pass)) {
                $em = "Registrar password is required";
                header("Location: ../student-edit.php?perror=$em&$data");
                exit;
            } else if (empty($new_pass)) {
                $em = "New password is required";
                header("Location: ../student-edit.php?perror=$em&$data");
                exit;
            } else if (empty($c_new_pass)) {
                $em = "Confirm password is required";
                header("Location: ../student-edit.php?perror=$em&$data");
                exit;
            } else if ($new_pass !== $c_new_pass) {
                $em = "New password and Confirm password does not match";
                header("Location: ../student-edit.php?perror=$em&$data");
                exit;
            } else if (!regPasswordVerify($r_user_pass,$conn, $id)) {
                $em = "Incorrect registrar password";
                header("Location: ../student-edit.php?perror=$em&$data");
                exit;
            }else {
            //    hashing the password
            $new_pass = password_hash($new_pass, PASSWORD_DEFAULT);
                $sql = "UPDATE students SET password = ?
                        WHERE student_id = ?";

                $stmt = $conn->prepare($sql);
                $stmt->execute([$new_pass, $student_id]);
                $sm = "The password has been changed successfully!";
                header("Location: ../student-edit.php?psuccess=$sm&$data");
                exit;
            }



        } else {
            $em = "An error Occurred";
            header("Location: ../student-edit.php?error=$em&$data");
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
