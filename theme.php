<?php

session_start();

include("config/db.php");

if(!isset($_SESSION['user_id'])){
    exit();
}

$user_id = $_SESSION['user_id'];

$currentTheme = $_GET['theme'] ?? 'dark';

/*
|--------------------------------------------------------------------------
| VALIDATE THEME
|--------------------------------------------------------------------------
*/

if(
    $currentTheme != 'dark'
    &&
    $currentTheme != 'light'
){
    $currentTheme = 'dark';
}

/*
|--------------------------------------------------------------------------
| UPDATE USER THEME
|--------------------------------------------------------------------------
*/

$conn->query("
    UPDATE users
    SET theme='$currentTheme'
    WHERE user_id='$user_id'
");

/*
|--------------------------------------------------------------------------
| REDIRECT BACK
|--------------------------------------------------------------------------
*/

header("Location: " . $_SERVER['HTTP_REFERER']);

exit();

?>