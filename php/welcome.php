<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: index.html");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Bem-vindo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="col-md-4">
        <div class="card p-4">
            <h2 class="text-center">Bem-vindo!</h2>
            <p class="text-center">
                Você está logado como <strong><?= $_SESSION['user']['nome'] ?></strong>
            </p>

            <a href="sair.php" class="btn btn-danger w-100">Sair</a>
        </div>
    </div>
</div>

</body>
</html>
