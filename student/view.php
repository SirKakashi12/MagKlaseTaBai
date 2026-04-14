<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
</head>
<body>
<h1>Wellcome student</h1>
<?php  
require_once "../session/session.php";

$x = $_SESSION['user_id'];

echo $x ;?>
</body>
</html>