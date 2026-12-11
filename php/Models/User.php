<?php 
function creadentialsMatch($user_mail, $user_password) {
	if ($user_mail === "admin" and $user_password === "admin") {
		return true;
	}
	return false;
}
?>