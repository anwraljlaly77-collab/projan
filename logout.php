<?php
    echo '<script>alert("وداعا")</script>';
    session_start();
    $_SESSION["id"] = "";
    session_destroy();
    header('location: index.php');