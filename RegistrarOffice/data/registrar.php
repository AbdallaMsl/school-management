<?php
// Registrar password
function regPasswordVerify($r_user_pass,$conn, $r_user_id){
    $sql = "SELECT * FROM registrar_office
            WHERE r_user_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$r_user_id]);

    if($stmt->rowcount() == 1){
        $r_user = $stmt->fetch();
        $pass = $r_user['password'];

        if(password_verify($r_user_pass, $pass)){
            return 1;
        }else{
            return 0;
        }
    }else {
        return 0;
    }
}