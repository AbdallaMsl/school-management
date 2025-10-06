<?php
// old password
function oldPasswordVerify($old_pass,$conn, $teacher_id){
    $sql = "SELECT * FROM teachers
            WHERE teacher_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$teacher_id]);

    if($stmt->rowcount() == 1){
        $teacher = $stmt->fetch();
        $pass = $teacher['password'];

        if(password_verify($old_pass, $pass)){
            return 1;
        }else{
            return 0;
        }
    }else {
        return 0;
    }
}