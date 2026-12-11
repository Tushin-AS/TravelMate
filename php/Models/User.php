<?php 
function creadentialsMatch(string $user_mail, string $user_password) {
	if ($user_mail === "admin" and $user_password === "admin") {
		return true;
	}
	return false;
}
?>