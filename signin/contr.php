<?php
declare(strict_types=1);

function is_field_empty(string $username_Id, string $pwd_Id)
{
	if (empty($username_Id) || empty($pwd_Id)) {
		return true;
	}
	return false;
}

function is_user_have_data_from_ustp(object $ustppdo, string $username_Id, string $password_Id)
{
	if (get_ustp_id($ustppdo, $username_Id, $password_Id)) {
		return true;
	}
	return false;
}

function is_admin(object $pdo, string $username_Id, string $password_Id) : bool
{
	if (check_admin($pdo, $username_Id, $password_Id)) {
		return true;
	}
	return false;
}