<?php
session_start();
$_SESSION = [];
session_destroy();
header('Location: /MedicalStoreManagement/index.php');
exit();
