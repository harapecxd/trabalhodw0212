<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar conta</title>
</head>
<body>
    <h2>Criar conta</h2>

    <form action="salvar_usuario.php" method="post" enctype="multipart/form-data">
        Nome: <br>
        <input type="text" name="nome"> <br><br>
        Usuário: <br>
        <input type="text" name="user"> <br><br>
        E-mail: <br>
        <input type="text" name="email"> <br><br>
        Senha: <br>
        <input type="password" name="senha"> <br><br>
        Foto: <br>
        <input type="file" name="foto"> <br><br>

        <input type="submit" value="Cadastrar">
        <a href="index.php">Voltar...</a>
    </form>
</body>
</html>