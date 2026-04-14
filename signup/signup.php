<!-- sign_up -->
<?php
require_once "../session/session.php";



if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['ustp_id'])) {
    $ustp_id = $_SESSION['ustp_id'];

    $username = $_POST['username'];
    $fullname = $_POST['fullname'];
    $pwd = $_POST['pwd'];
    $repwd = $_POST['repwd'];
    $email = $_POST['email'];
    $cellno = $_POST['cellno'];

    require_once "../database/database.php";
    require_once "../ustpdata/ustpdata.php";
    require_once "model.php";
    require_once "contr.php";

    //error Shits checkpoint
    $errors = [];

    if (is_field_empty($username,$fullname,$pwd,$repwd,$email,$cellno)) { 
        $errors['field_empty'] = "fill in all the fields" ;
    }
    if (is_username_taken($pdo, $username)) { 
        $errors['username_taken'] = "Username Already Taken" ;
    }
    if (is_email_invalid($email)) {
        $errors['email_invalid'] = "Email is Not Correct" ;
    }
    if (is_password_not_the_same($pwd,$repwd)) {
        $errors['password_confirmation'] = "password is not the same" ;
    }
    

    require_once "../session/session.php";

    if ($errors) {
        $_SESSION['errors_signup'] = $errors;
        header("Location: ../signup/view.php");
        exit();
    }

    $role = get_role($ustppdo, $ustp_id);
    $role = $role['role'];
    
    regester_user($pdo,$ustp_id, $username,$fullname,$pwd,$email,$cellno,$role);
    $_SESSION['notif_signup']['success'] = "Registered successfully";
    
    unset($_SESSION['ustp_id']);
    $errors['password_confirmation'] = "password is not the same" ;
    header("Location: ../signup/view.php");
    exit();

} else {
    header("Location: ../signup/view.php");
    exit();
}