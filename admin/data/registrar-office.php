<?php

// Get Registrars by ID
function getRegistrarById($r_user_id,$conn){
    $sql = "SELECT * FROM registrar_office
            WHERE r_user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$r_user_id]);

    if($stmt->rowcount() >= 1){
        $r_user = $stmt->fetch();
        return $r_user;
    }else {
        return 0;
    }
}

// All Registrars
function getAllRegistrars($conn){
    $sql = "SELECT * FROM registrar_office";
    $stmt = $conn->prepare($sql);
    $stmt->execute();

    if($stmt->rowcount() >= 1){
        $r_users = $stmt->fetchAll();
        return $r_users;
    }else {
        return 0;
    }
}

// Check if the username is unique
function unameIsUnique($uname, $conn, $r_user_id=0){
    $sql = "SELECT username, r_user_id FROM registrar_office
            WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$uname]);
    if($r_user_id == 0){
        if($stmt->rowcount() >= 1){
            return 0;
        }else {
            return 1;
        }
    }else{
        if($stmt->rowcount() >= 1){
            $r_user = $stmt->fetch();
            if($r_user['r_user_id'] == $r_user_id){
                return 1;
            }else return 0;
        }else {
            return 1;
        }
    }
    
}

// Delete

function removeRegistrar($id, $conn){
    $sql = "DELETE FROM registrar_office
            WHERE r_user_id = ?";
    $stmt = $conn->prepare($sql);
    $re  = $stmt->execute([$id]);

    if($re){
        return 1;
    }else {
        return 0;
    }
}