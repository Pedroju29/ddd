<?php
include('../config/constants.php'); // Include the constants file to access configuration settings
 
session_destroy();   // Destroy all data registered to a session

header('location: ' . SITEURL . 'admin/login.php');   // Destroy all data registered to a session
?>
