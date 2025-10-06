<?php
session_start();
if (isset($_SESSION['student_id']) 
    && isset($_SESSION['role'])) {

    	if ($_SESSION['role'] == "Student") {

		  if(isset($_FILES['pp']['name'])){

			include("../../DB_connection.php");
			include("../data/student.php");

			$student_id = $_SESSION['student_id'];
			$student = getStudentsById($student_id,$conn);
			$uname = $student['username'];
			$img_name = $_FILES['pp']['name'];
			$tmp_name = $_FILES['pp']['tmp_name'];
			$error = $_FILES['pp']['error'];
			
			if($error === 0){
				$img_ex = pathinfo($img_name, PATHINFO_EXTENSION);
				$img_ex_to_lc = strtolower($img_ex);

				$allowed_exs = ['jpg', 'jpeg', 'png'];
				if(in_array($img_ex_to_lc, $allowed_exs)){
					$new_img_name = uniqid($uname, true).'.'.$img_ex_to_lc;
					$img_upload_path = "../../img/".$new_img_name;
					// Adding the image to the img folder
					move_uploaded_file($tmp_name, $img_upload_path);

					// Adding the name of the image to the database
					$sql = "UPDATE students SET pp = ? WHERE student_id = ?";
					$stmt = $conn->prepare($sql);
					$stmt->execute([$new_img_name, $student_id]);

					$sm = "Image changed successfully";
					header("Location: ../index.php?success=$sm");
					exit;
				}else{
					$em = "You can't upload files of this type";
					header("Location: ../index.php?error=$em");
					exit;
				}
			}else{
				$em = "No image selected!";
				header("Location: ../index.php?error=$em");
				exit;
			}
		   }
	} else {
    	    header("Location: ../login.php");
    	    exit;
    	}
} else {
    header("Location: ../login.php");
    exit;
}


?>