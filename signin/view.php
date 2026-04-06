<!-- view signin -->
<?php
require_once "session/session.php";

function check_error_message() {
    if (isset($_SESSION['errors_signin'])) {
        $errors = $_SESSION['errors_signin'];

        echo "<br>";

        foreach ($errors as $key => $value) {
            echo '<p class = "alert alert-secondary alert-danger text-danger">' . $key . ' : ' . $value . '</p>';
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
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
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
<body class="bg-dark text-light">
	<div class="container d-flex justify-content-center align-items-center vh-100">
	    <div class="card bg-dark text-light border-secondary shadow-lg p-4" style="width: 100%; max-width: 400px;">
	        <h3 class="text-center mb-4 text-light">Sign In</h3>
	        <?php check_error_message(); ?>
	        <form action="/signin/signin.php" method="post">
	            <div class="mb-3">
	                <label class="form-label">Username / ID</label>
	                <input type="text" name="username" class="form-control bg-dark text-light border-secondary" placeholder="Enter username">
	            </div>
	            <div class="mb-3">
	                <label class="form-label">Password</label>
	                <input type="password" name="pwd" class="form-control bg-dark text-light border-secondary" placeholder="Enter password">
	            </div>
	            <button type="submit" class="btn btn-light w-100 text-dark fw-semibold">
	                Sign In
	            </button>
	        </form>
	    </div>
	</div>
</body>
</html>