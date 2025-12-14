<?php
session_start();
session_destroy();
header("Location: /missing_persons_system/admin_login.php");
exit();


