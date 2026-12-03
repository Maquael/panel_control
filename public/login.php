<?php
session_start();

if(isset($_POST['user']) && isset($_POST['password']) && $_POST['user']=='macael' && $_POST['password']=='1234') {
    $_SESSION['user']=$_POST['user'];
    header('Location: principal.php');
    exit;
}else{
    $_SESSION['message']='El usuario y/o la contraseña son erroneos';
    header('Location: index.php');
    exit;
}
