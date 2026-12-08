<?php
// Αποσύνδεση: σβήνει το session και γυρνάει στην αρχική
session_start();
session_destroy();
header('Location:index.php');
exit;
?>

