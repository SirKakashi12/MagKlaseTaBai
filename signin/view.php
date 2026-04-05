<!-- view signin -->
<?php
require_once "session/session.php";

function check_error_message() {
    if (isset($_SESSION['errors_signin'])) {
        $errors = $_SESSION['errors_signin'];

        echo "<br>";

        foreach ($errors as $key => $value) {
            echo '<p>' . $key . ' : ' . $value . '</p>';
        }

        unset($_SESSION['errors_signin']);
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
	<h1>sign in</h1>
	<form action="/signin/signin.php" method="post">
		<input type="text" name="username" placeholder="username/Id">  <br>
		<input type="password" name="pwd" placeholder="password/Id"> <br>

		<button >submit</button>
	</form>
<?php 
check_error_message();
?>

</body>
</html>