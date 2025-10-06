<?php
session_start();
if (isset($_SESSION['teacher_id']) 
    && isset($_SESSION['role'])) {

    	if ($_SESSION['role'] == "Teacher") {

			include("../../DB_connection.php");
			$teacher_id = $_SESSION['teacher_id'];

			$sql = "UPDATE teachers SET pp = ? WHERE  teacher_id = ?";
			$stmt = $conn->prepare($sql);
			$stmt->execute(["", $teacher_id]);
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