<?php
require_once 'config.php';
$userModel->logout();
header('Location: index.php');
exit;
