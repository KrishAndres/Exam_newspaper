<?php  
require_once 'classes/Database.php';
require_once 'classes/User.php';
require_once 'classes/Article.php';
require_once 'classes/Category.php';

// Create DB object
$databaseObj = new Database();

// Pass DB object to all other classes
$userObj = new User($databaseObj);
$articleObj = new Article($databaseObj);
$categoryObj = new Category($databaseObj);

$userObj->startSession();
