<?php
session_start();

if (!isset($_SESSION['user'])) {
    $_SESSION['message'] = "No está logueado";
    header('Location: index.php');
    exit;
}
