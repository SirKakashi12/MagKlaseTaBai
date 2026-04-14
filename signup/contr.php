<?php
declare(strict_types=1);

function is_field_empty(string $username,string $fullname,string $pwd,string $repwd,string $email,string $cellno)
{
	if (empty($username) || empty($fullname) || empty($pwd) || empty($repwd) || empty($email) || empty($cellno) ) {
		return true;
	}
	return false;
}

function is_username_taken(object $pdo, string $username) : bool
{
	if ( get_username($pdo, $username) !== false) {
		return true;
	}
	return false;
}


function is_email_invalid(string $email) : bool
{
	if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
		return true;
	}
	return false;
}


function is_password_not_the_same(string $pwd,string $repwd) : bool
{
	if ($pwd != $repwd) {
		return true;
	}
	return false;
}


