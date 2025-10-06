<?php
session_start();
if (
    isset($_SESSION['admin_id']) &&
    isset($_SESSION['role'])
) {

    if ($_SESSION['role'] == "Admin") {


        if (
            isset($_POST["sname"])     &&
            isset($_POST["slogan"])     &&
            isset($_POST["about"])     &&
            isset($_POST["year"])     &&
            isset($_POST["semester"])) {

            include("../../DB_connection.php");


            $sname = $_POST['sname'];
            $slogan = $_POST['slogan'];
            $about = $_POST['about'];
            $year = $_POST['year'];
            $semester = $_POST['semester'];

            if (empty($sname)) {
                $em = "School Name is required";
                header("Location: ../setting.php?error=$em&$data");
                exit;
            } else if (empty($slogan)) {
                $em = "Slogan is required";
                header("Location: ../setting.php?error=$em&$data");
                exit;
            } else if (empty($about)) {
                $em = "About is required";
                header("Location: ../setting.php?error=$em&$data");
                exit;
            } else if (empty($year)) {
                $em = "Current Year is required";
                header("Location: ../setting.php?error=$em&$data");
                exit;
            } else if (empty($semester)) {
                $em = "Current Semester is required";
                header("Location: ../setting.php?error=$em&$data");
                exit;
            }else {
               $id = 1; 
               $sql = "UPDATE setting SET current_year =?, current_semester=?, school_name =?, slogan =?, about =?
                    WHERE id = ?";

                        $stmt = $conn->prepare($sql);
                        $stmt->execute([$year, $semester, $sname, $slogan, $about, $id]);
                        $sm = "Settings successfully updated!";
                        header("Location: ../setting.php?success=$sm&$data");
                        exit;
            }



        } else {
            $em = "An error Occurred";
            header("Location: ../setting.php?error=$em");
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
