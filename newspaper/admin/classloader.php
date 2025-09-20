<?php  
require_once 'classes/Database.php';
require_once 'classes/User.php';
require_once 'classes/Article.php';
require_once 'classes/Category.php';

// Instantiate database first
$databaseObj = new Database();

// Pass $databaseObj to classes that need it
$userObj = new User($databaseObj);
$articleObj = new Article($databaseObj);
$categoryObj = new Category($databaseObj);

$userObj->startSession();