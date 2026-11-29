<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$idusuario = $_SESSION['idusuario'];

$sql = "SELECT * FROM usuario WHERE idusuario = $idusuario";
$resultado = mysqli_query($conexao, $sql);
$usuario = mysqli_fetch_array($resultado);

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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php require_once "menu.php"; ?>

    <div class="container">
        <h2 class="mb-3">Meu perfil</h2>

        <?php
        if (isset($_GET['erro'])) {
            echo "<div class='alert alert-danger'>Esse e-mail ou usuário já está sendo usado.</div>";
        }
        ?>

        <form action="atualizar_usuario.php" method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Nome</label>
                <input type="text" name="nome" class="form-control" value="<?php echo $nome; ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Usuário</label>
                <input type="text" name="user" class="form-control" value="<?php echo $user; ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">E-mail</label>
                <input type="text" name="email" class="form-control" value="<?php echo $email; ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label d-block">Foto atual</label>
                <?php
                if ($foto != "") {
                    echo "<img src='imagem_usuario/$foto' width='100' class='rounded-circle mb-2'>";
                }
                ?>
                <input type="file" name="foto" class="form-control">
                <div class="form-text">Deixe em branco para manter a foto atual.</div>
            </div>

            <button type="submit" class="btn btn-success">Salvar alterações</button>
            <a href="home.php" class="btn btn-secondary">Voltar</a>
        </form>
    </div>
</body>
</html>
