<?php
declare(strict_types=1);

function regester_user(object $pdo,int $ustp_id, string $username,string $fullname,string $pwd,string $email,string $cellno,string $role)
{
    $query = "INSERT INTO users (ustp_id, username, fullname, password, email, cellno, role)
              VALUES (:ustp_id, :username, :fullname, :pwd, :email, :cellno, :role)";

    $stmt = $pdo->prepare($query);

    $stmt->bindParam(":ustp_id", $ustp_id);
    $stmt->bindParam(":username", $username);
    $stmt->bindParam(":fullname", $fullname);
    $stmt->bindParam(":pwd", $pwd);
    $stmt->bindParam(":email", $email);
    $stmt->bindParam(":cellno", $cellno);
    $stmt->bindParam(":role", $role);

    $stmt->execute();

    return true;
}

function get_username(object $pdo, string $username)
{
    $query = "SELECT username FROM users WHERE username = :username;";

    $stmt = $pdo->prepare($query);
    $stmt->bindParam(":username", $username);
    $stmt->execute();

    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    return $result;
}


function get_role(object $ustppdo, string $ustp_id)
{
    $query = "SELECT role FROM users WHERE ustp_id = :ustp_id ";
    
    $stmt = $ustppdo->prepare($query);
    $stmt->bindParam(":ustp_id", $ustp_id); 
    $stmt->execute();

    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    return $result;
}
