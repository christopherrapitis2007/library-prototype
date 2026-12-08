<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location:login.php");
    exit;
}

//RBAC (Role-Based Access Control)
function onlyRole($role){
if($_SESSION['role_id']!=$role){
echo'Forbidden Action';
exit;
}
}
?>

