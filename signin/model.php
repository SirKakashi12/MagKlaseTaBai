<?php
declare(strict_types=1);

function get_ustp_id(PDO $ustppdo, string $username_Id, string $password_Id): bool
{
    $query = "SELECT user_id FROM users WHERE ustp_id = :username_Id AND ustp_id = :password_Id LIMIT 1";
    
    $stmt = $ustppdo->prepare($query);
    $stmt->bindParam(":username_Id", $username_Id);
    $stmt->bindParam(":password_Id", $password_Id); 
    $stmt->execute();

    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    return $result ? true : false;
}