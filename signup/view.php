<!-- view signUP -->
<?php
require_once "../session/session.php";

function check_error_message() {
    if (isset($_SESSION['errors_signup'])) {
        $errors = $_SESSION['errors_signup'];

        echo "<br>";

        foreach ($errors as $key => $value) {
            echo '<p class = "alert alert-secondary alert-danger text-danger">' . $key . ' : ' . $value . '</p>';
        }

        unset($_SESSION['errors_signup']);
    }
}

function check_notif_message() {
    if (isset($_SESSION['notif_signup'])) {
        $errors = $_SESSION['notif_signup'];

        echo "<br>";

        foreach ($errors as $key => $value) {
            echo '<p class = "alert alert-secondary alert-danger text-danger">' . $key . ' : ' . $value . '</p>';
        }

        unset($_SESSION['notif_signup']);
    }
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Sign Up</title>
</head>
<style>
* {
	margin: 0;
	padding: 0;
}
body {
	margin: 0;
	padding: 0;
}
</style>
<body>
	<h1>sign up</h1>
	<?php check_error_message(); check_notif_message();?>
	<form action="/signup/signup.php" method="post">
		<input type="text" name="username" placeholder="Username">
		<input type="text" name="fullname" placeholder="Fullname">
		<input type="password" name="pwd" placeholder="Password">
		<input type="password" name="repwd" placeholder="Verify Password">
		<input type="text" name="email" placeholder="Email">
		<input type="tel" name="cellno" placeholder="Cell No:">

		<button >submit</button>
		
	</form>

</body>
</html>