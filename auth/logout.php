<?php
require_once '../php/users.php';

logout_user();

header("location: login.php");
exit;
?>