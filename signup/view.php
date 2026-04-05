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
	<form action="/signup/.php" method="post">
		<input type="text" name="username" placeholder="Username">
		<input type="text" name="fullname" placeholder="Fullname">
		<input type="password" name="pwd" placeholder="Password">
		<input type="password" name="repwd" placeholder="Verify Password">
		<input type="email" name="email" placeholder="Email">
		<input type="tel" name="cellno" placeholder="Cell No:">

		<button >submit</button>
		
	</form>

</body>
</html>