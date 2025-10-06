<?php
session_start();
if (
    isset($_SESSION['admin_id']) &&
    isset($_SESSION['role'])
) {

    if ($_SESSION['role'] == "Admin") {
            if(isset($_POST['grade']) &&
            isset($_POST['grade_code'])){

        include("../../DB_connection.php");
        
        $grade = $_POST['grade'];
        $grade_code = $_POST['grade_code'];

        $data = 'grade='.$grade.'&grade_code='.$grade_code;

            if (empty($grade)) {
                $em = "Grade is required";
                header("Location: ../grade-add.php?error=$em&$data");
                exit;
            } else if (empty($grade_code)) {
                $em = "Grade code is required";
                header("Location: ../grade-add.php?error=$em&$data");
                exit;
            }else {
               
                $sql = "INSERT INTO grades(grade, grade_code) VALUES(?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->execute([$grade, $grade_code]);
                $sm = "New grade created successfully";
                header("Location: ../grade-add.php?success=$sm");
                exit;
            }



        } else {
            $em = "An error Occurred";
            header("Location: ../grade-add.php?error=$em");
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
