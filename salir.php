<?php
    session_start();
    session_unset();
    session_destroy();
    header("Location: http://localhost/Pro-Internet/Proyecto/index.php");
    exit();
?>
