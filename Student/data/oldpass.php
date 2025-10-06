<?php
// old password
function oldPasswordVerify($old_pass,$conn, $student_id){
    $sql = "SELECT * FROM students
            WHERE student_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$student_id]);

    if($stmt->rowcount() == 1){
        $student = $stmt->fetch();
        $pass = $student['password'];

        if(password_verify($old_pass, $pass)){
            return 1;
        }else{
            return 0;
        }
    }else {
        return 0;
    }
}