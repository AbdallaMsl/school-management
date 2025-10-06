<?php
session_start();
if (
    isset($_SESSION['admin_id']) &&
    isset($_SESSION['role'])
) {

    if ($_SESSION['role'] == "Admin") {
            if(isset($_POST['grade']) &&
            isset($_POST['section'])){

        include("../../DB_connection.php");
        
        $grade = $_POST['grade'];
        $section = $_POST['section'];

        $data = 'grade='.$grade.'&section='.$section;

            if (empty($grade)) {
                $em = "Grade is required";
                header("Location: ../class-add.php?error=$em&$data");
                exit;
            } else if (empty($section)) {
                $em = "Section code is required";
                header("Location: ../class-add.php?error=$em&$data");
                exit;
            }else {
                // check if the class already exists
                    $sql_check = "SELECT * FROM class 
                      WHERE grade=? AND section=?";
                    $stmt_check = $conn->prepare($sql_check);
                    $stmt_check->execute([$grade, $section]);
                if ($stmt_check->rowCount() > 0) {
                        $em  = "The class already exists";
                     header("Location: ../class-add.php?error=$em&$data");
                     exit;
                    }else {
                    
                $sql = "INSERT INTO class(grade, section) VALUES(?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->execute([$grade, $section]);
                $sm = "New class created successfully";
                header("Location: ../class-add.php?success=$sm");
                exit;
                }
            }



        } else {
            $em = "An error Occurred";
            header("Location: ../class-add.php?error=$em");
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
