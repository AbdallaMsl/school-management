<?php
session_start();
if (
    isset($_SESSION['student_id']) &&
    isset($_SESSION['role'])
) {

    if ($_SESSION['role'] == "Student") {


        if (
            isset($_POST["old_pass"]) &&
            isset($_POST["new_pass"])   &&
            isset($_POST["c_new_pass"])) {

            include("../../DB_connection.php");
            include("../data/oldpass.php");

            $old_pass = $_POST['old_pass'];
            $new_pass = $_POST['new_pass'];
            $c_new_pass = $_POST['c_new_pass'];
            $id = $_SESSION['student_id'];


            $data = 'student_id='.$student_id.'#change_password';
            if (empty($old_pass)) {
                $em = "Old password is required";
                header("Location: ../pass.php?perror=$em&$data");
                exit;
            } else if (empty($new_pass)) {
                $em = "New password is required";
                header("Location: ../pass.php?perror=$em&$data");
                exit;
            } else if (empty($c_new_pass)) {
                $em = "Confirm password is required";
                header("Location: ../pass.php?perror=$em&$data");
                exit;
            } else if ($new_pass !== $c_new_pass) {
                $em = "New password and Confirm password does not match";
                header("Location: ../pass.php?perror=$em&$data");
                exit;
            } else if (!oldPasswordVerify($old_pass,$conn, $id)) {
                $em = "Incorrect old password";
                header("Location: ../pass.php?perror=$em&$data");
                exit;
            }else {
            //    hashing the password
            $new_pass = password_hash($new_pass, PASSWORD_DEFAULT);
                $sql = "UPDATE students SET password = ?
                        WHERE student_id = ?";

                $stmt = $conn->prepare($sql);
                $stmt->execute([$new_pass, $id]);
                $sm = "The password has been changed successfully!";
                header("Location: ../pass.php?psuccess=$sm&$data");
                exit;
            }



        } else {
            $em = "An error Occurred";
            header("Location: ../pass.php?error=$em&$data");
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
