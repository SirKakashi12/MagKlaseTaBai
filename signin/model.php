<?php
declare(strict_types=1);

function get_ustp_id(object $ustppdo, string $username_Id, string $password_Id): bool
{
    $query = "SELECT user_id FROM users WHERE ustp_id = :username_Id AND ustp_id = :password_Id LIMIT 1";
    
    $stmt = $ustppdo->prepare($query);
    $stmt->bindParam(":username_Id", $username_Id);
    $stmt->bindParam(":password_Id", $password_Id); 
    $stmt->execute();

    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    return $result ? true : false;
}



function check_admin(object $pdo, string $username_Id, string $password_Id): bool
{
    $query = "SELECT user_id FROM users WHERE username = :username_Id AND password = :password_Id LIMIT 1";
    
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(":username_Id", $username_Id);
    $stmt->bindParam(":password_Id", $password_Id); 
    $stmt->execute();

    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    return $result ? true : false;
}


function get_user_id(object $pdo, string $username_Id, string $password_Id) : int
{
    $query = "SELECT user_id FROM users WHERE username = :username_Id AND password = :password_Id LIMIT 1";

    $stmt = $pdo->prepare($query);
    $stmt->bindParam(":username_Id", $username_Id);
    $stmt->bindParam(":password_Id", $password_Id); 
    $stmt->execute();

    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    return $result ? (int)$result['user_id'] : 0;

}


function is_there_a_role(object $pdo, string $username_Id, string $password_Id) : string
{
    $query = "SELECT role FROM users WHERE username = :username_Id AND password = :password_Id LIMIT 1";

    $stmt = $pdo->prepare($query);
    $stmt->bindParam(":username_Id", $username_Id);
    $stmt->bindParam(":password_Id", $password_Id); 
    $stmt->execute();

    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    return $result ? $result['role'] : '';

}

