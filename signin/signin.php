<!-- sign_in -->

<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username_Id = $_POST['username'];
    $password_Id = $_POST['pwd'];

    require_once "../database/database.php";
    require_once "../ustpdata/ustpdata.php";
    require_once "model.php";
    require_once "contr.php";

    //error Shits checkpoint
    $errors = [];
    if (is_field_empty($username_Id,$password_Id)) { 
        $errors['field_empty'] = "fill in all the fields" ;
    }
    if (!is_user_have_data_from_ustp($ustppdo, $username_Id, $password_Id)) { 
        $errors['no_data_from_ustp_or_wrong_input'] = "you dont have data from ustp database please go the the ustp Villa to regester or you haved missed input " ;
    }
    

    require_once "../session/session.php";

    if ($errors) {
        $_SESSION['errors_signin'] = $errors;
        header("Location: ../index.php");
        exit();
    }

   //logic shit
    header("Location: ../signup/view.php");
    exit();


} else {
    header("Location: ../index.php");
    exit();
}