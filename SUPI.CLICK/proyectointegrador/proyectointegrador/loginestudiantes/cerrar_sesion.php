<?php
session_start();
session_unset();
session_destroy();
header("Location: ../index.php"); // o a la página de login que quieras
exit();
?>