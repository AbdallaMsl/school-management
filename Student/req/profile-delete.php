<?php
session_start();
if (isset($_SESSION['student_id']) 
    && isset($_SESSION['role'])) {

    	if ($_SESSION['role'] == "Student") {

			include("../../DB_connection.php");
			include("../data/student.php");
			$student_id = $_SESSION['student_id'];

			$sql = "UPDATE students SET pp = ? WHERE  student_id = ?";
			$stmt = $conn->prepare($sql);
			$stmt->execute(["", $student_id]);
			header("Location: ../index.php");
					 
	} else {
    	    header("Location: ../login.php");
    	    exit;
    	}
} else {
    header("Location: ../login.php");
    exit;
}


?>