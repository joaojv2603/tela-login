<?php
session_start();

$email = $_POST['email'];
$senha = $_POST['senha'];

$conn = new mysqli("localhost", "root", "", "sistema_login");

$sql = "SELECT * FROM usuarios WHERE email='$email'";
$res = $conn->query($sql);

if ($res->num_rows == 0) {
    header("Location: index.html?msg=E-mail não encontrado&type=erro");
    exit;
}

$user = $res->fetch_assoc();

if (!password_verify($senha, $user['senha'])) {
    header("Location: index.html?msg=Senha incorreta&type=erro");
    exit;
}

$_SESSION['user'] = $user;

header("Location: welcome.php");
exit;
