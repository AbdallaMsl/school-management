<?php
session_start();
if (
    isset($_SESSION['admin_id']) &&
    isset($_SESSION['role'])
) {

    if ($_SESSION['role'] == "Admin") {


        if (
            isset($_POST["section_id"])     &&
            isset($_POST["section"])) {

            include("../../DB_connection.php");


            $section_id = $_POST['section_id'];
            $section = $_POST['section'];

            $data = 'section_id='.$section_id;

            if (empty($section)) {
                $em = "Section is required";
                header("Location: ../section-edit.php?error=$em&$data");
                exit;
            }else {
               $sql = "UPDATE section SET section =? WHERE section_id = ?";

                        $stmt = $conn->prepare($sql);
                        $stmt->execute([$section, $section_id]);
                        $sm = "Section successfully updated!";
                        header("Location: ../section-edit.php?success=$sm&$data");
                        exit;
            }



        } else {
            $em = "An error Occurred";
            header("Location: ../section-edit.php?error=$em");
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
