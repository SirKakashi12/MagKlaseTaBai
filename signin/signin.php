<!-- sign_in -->

<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username_Id = $_POST['username'];
    $password_Id = $_POST['pwd'];

    require_once "../database/database.php";
    require_once "../ustpdata/ustpdata.php";
    require_once "model.php";
    require_once "contr.php";

    require_once "../session/session.php";
   

   


    //error Shits checkpoint
    $errors = [];
    if (is_field_empty($username_Id,$password_Id)) { 
        $errors['field_empty'] = "fill in all the fields" ;
    }

    if ($errors) {
        $_SESSION['errors_signin'] = $errors;
        header("Location: ../index.php");
        exit();
    }

    //logic shit

    if (is_there_a_role($pdo, $username_Id, $password_Id)) {
        if (is_there_a_role($pdo, $username_Id,$password_Id) === 'student') {
            $user_id = get_user_id($pdo, $username_Id,$password_Id);
            $_SESSION['user_id'] = $user_id;
            header("Location: ../student/view.php");
            exit();
        }
        if (is_there_a_role($pdo, $username_Id,$password_Id) === 'teacher') {
            $user_id = get_user_id($pdo, $username_Id,$password_Id);
            $_SESSION['user_id'] = $user_id;
            header("Location: ../teacher/view.php");
            exit();
        }
        if (is_there_a_role($pdo, $username_Id,$password_Id) === 'admin') {
            is_admin($pdo, $username_Id,$password_Id);
            $user_id = get_user_id($pdo, $username_Id,$password_Id);
            $_SESSION['user_id'] = $user_id;
            header("Location: ../admin/view.php");
            exit();
        }
    } 
    

    if (!is_user_have_data_from_ustp($ustppdo, $username_Id, $password_Id)) { 
        $errors['no_data_from_ustp_or_wrong_input'] = "you dont have data from ustp database please go the the ustp Villa to regester or you haved missed input " ;
    }


    // sign up
    $_SESSION['ustp_id'] = $username_Id;
    header("Location: ../signup/view.php");
    exit();


} else {
    header("Location: ../index.php");
    exit();
}