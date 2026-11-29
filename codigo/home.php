<?php
require_once "verificar_sessao.php";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Replay</title>
</head>
<body>
    <h2>Olá, <?php echo $_SESSION['nome']; ?>!</h2>

    <img src="imagem_usuario/<?php echo $_SESSION['foto']; ?>" width="100"> <br> <br>

    <a href="form_filme.php">Logar filme</a> <br>
    <a href="listar_filme.php">Meus filmes</a> <br>
    <a href="form_serie.php">Logar série</a> <br>
    <a href="listar_serie.php">Minhas series</a> <br>
    <a href="form_musica.php">Logar musica</a> <br>
    <a href="listar_musica.php">Minhas musicas</a> <br>

    <a href="deslogar.php">Sair...</a>
</body>
</html>
