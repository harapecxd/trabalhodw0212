<?php
// Só deixa entrar quem está logado
require_once "verificar_sessao.php";
require_once "conexao.php";

$idusuario = $_SESSION['idusuario'];

// Busca os dados da pessoa que está logada
$sql = "SELECT * FROM usuario WHERE idusuario = $idusuario";
$resultado = mysqli_query($conexao, $sql);
$usuario = mysqli_fetch_array($resultado);

// Guarda cada dado numa variável para usar no formulário
$nome = $usuario['nome'];
$user = $usuario['user'];
$email = $usuario['email'];
$foto = $usuario['foto'];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu perfil</title>
    <link href="style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php require_once "menu.php"; ?>

    <div class="container">
        <h2>Meu perfil</h2>

        <?php
        // Se voltou da página de atualizar com erro, mostra o aviso
        if (isset($_GET['erro'])) {
            echo "<p>Esse e-mail ou usuário já está sendo usado.</p>";
        }
        ?>

        <form action="atualizar_usuario.php" method="post" enctype="multipart/form-data">
            Nome: <br>
            <input type="text" name="nome" class="form-control" value="<?php echo $nome; ?>" required> <br>

            Usuário: <br>
            <input type="text" name="user" class="form-control" value="<?php echo $user; ?>" required> <br>

            E-mail: <br>
            <input type="text" name="email" class="form-control" value="<?php echo $email; ?>" required> <br>

            Foto atual: <br>
            <?php
            // Mostra a foto só se a pessoa tiver uma
            if ($foto != "") {
                echo "<img src='imagem_usuario/$foto' width='100'> <br>";
            }
            ?>

            Escolha outra foto (se quiser trocar): <br>
            <input type="file" name="foto" class="form-control"> <br>

            <button type="submit" class="btn btn-success">Salvar alterações</button>
            <a href="home.php">Voltar</a>
        </form>
    </div>
</body>
</html>