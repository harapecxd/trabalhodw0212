<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar conta</title>
    <link href="style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h2>Crie sua conta aqui!</h2>

        <form action="salvar_usuario.php" method="post" enctype="multipart/form-data">
            Nome: <br>
            <input type="text" name="nome" class="form-control"> <br><br>

            Usuário: <br>
            <input type="text" name="user" class="form-control"> <br><br>

            E-mail: <br>
            <input type="text" name="email" class="form-control"> <br><br>

            Senha: <br>
            <input type="password" name="senha" class="form-control"> <br><br>

            Foto: <br>
            <input type="file" name="foto" class="form-control"> <br><br>

            <input type="submit" value="Cadastrar" class="btn btn-success">
            <a href="index.php">Voltar</a>
        </form>
    </div>
</body>
</html>