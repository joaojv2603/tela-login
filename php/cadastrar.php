<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>

<?php
$erro = "";
$sucesso = "";

// SE ENVIAR O FORMULÁRIO
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome  = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    if (strlen($senha) < 6) {
        $erro = "A senha deve ter pelo menos 6 caracteres.";
    } else {
        $conn = new mysqli("localhost", "root", "", "sistema_login");

        $sql = "SELECT id FROM usuarios WHERE email='$email'";
        $query = $conn->query($sql);

        if ($query->num_rows > 0) {
            $erro = "Este e-mail já está cadastrado!";
        } else {
            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

            $sql = "INSERT INTO usuarios (nome, email, senha) VALUES ('$nome', '$email', '$senhaHash')";
            $conn->query($sql);

            $sucesso = "Conta criada com sucesso! Agora você pode fazer login.";
        }

        $conn->close();
    }
}
?>

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="col-md-4">

        <?php if ($erro): ?>
            <div class="alert alert-danger"><?= $erro ?></div>
        <?php endif; ?>

        <?php if ($sucesso): ?>
            <div class="alert alert-success"><?= $sucesso ?></div>
        <?php endif; ?>

        <div class="card p-4">
            <h3 class="text-center mb-3">Cadastrar</h3>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Nome</label>
                    <input type="text" name="nome" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">E-mail</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Senha</label>
                    <input type="password" name="senha" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-success w-100">Criar conta</button>
            </form>

            <p class="text-center mt-3">
                Já tem conta? <a href="index.html">Entrar</a>
            </p>
        </div>

    </div>
</div>

</body>
</html>
