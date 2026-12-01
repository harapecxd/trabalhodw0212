<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Replay Room</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>
    <div class="container" style="max-width: 400px;">
        <h2 class="mt-5 mb-4">Replay Room </h2>
        <br><br>
        <h6 class="slogan">Colecione experiências, não apenas títulos!</h6> <br><br><br>

        <?php
        if (isset($_GET['erro'])) {
            echo "<div class='alert alert-danger'>E-mail ou senha incorretos.</div>";
        }
        ?>

        <form action="verificar_login.php" method="post">
            <div class="mb-3">
                <label class="form-label">E-mail</label>
                <input type="text" name="email" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Senha</label>
                <input type="password" name="senha" class="form-control">
            </div>

            <button type="submit" class="btn btn-success">Logar</button>
            <a href="form_usuario.php">Não tem conta? Crie agora!</a>
        </form>
    </div>
</body>
</html>
