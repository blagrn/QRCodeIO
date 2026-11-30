<?php

include "check_login_status.php"; 
session_destroy(); 
header("Location: login.php"); 

?>