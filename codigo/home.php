<?php
// Só deixa entrar quem está logado
require_once "verificar_sessao.php";

// Conecta no banco de dados
require_once "conexao.php";

// Pega o id de quem fez login
$idusuario = $_SESSION['idusuario'];

// Busca só os favoritos dessa pessoa (favorito = 1)
$sql_filmes = "SELECT * FROM filme WHERE idusuario = $idusuario AND favorito = 1";
$filmes = mysqli_query($conexao, $sql_filmes);

$sql_series = "SELECT * FROM serie WHERE idusuario = $idusuario AND favorito = 1";
$series = mysqli_query($conexao, $sql_series);

$sql_musicas = "SELECT * FROM musica WHERE idusuario = $idusuario AND favorito = 1";
$musicas = mysqli_query($conexao, $sql_musicas);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Replay Room</title>
    <link href="style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php require_once "menu.php"; ?>

    <div class="container">

        <h2 class="saudacao">Olá, <?php echo $_SESSION['nome']; ?>!</h2>

        <?php
        // Mostra a foto só se a pessoa tiver uma
        
        $foto = $_SESSION['foto'];
        
        if ($foto != "") {
            echo "<img src='imagem_usuario/$foto' width='100'>";
        }
        ?>

        <br><br>

        <h4>O que você quer logar hoje?</h4>
        <a href="form_filme.php" class="btn btn-success">Filme</a>
        <a href="form_serie.php" class="btn btn-success">Série</a>
        <a href="form_musica.php" class="btn btn-success">Música</a>

        <br><br>

        <h4>Meus favoritos</h4>

        <h4>Filmes</h4>
        <?php
        // Repete uma vez para cada filme favorito
        while ($linha = mysqli_fetch_array($filmes)) {
            $titulo = $linha['titulo'];
            $estrelas = $linha['estrelas'];

            echo "<p>$titulo - nota $estrelas/5</p>";
        }
        ?>

        <h4>Séries</h4>
        <?php
        while ($linha = mysqli_fetch_array($series)) {
            $titulo = $linha['titulo'];
            $estrelas = $linha['estrelas'];

            echo "<p>$titulo - nota $estrelas/5</p>";
        }
        ?>

        <h4>Músicas</h4>
        <?php
        while ($linha = mysqli_fetch_array($musicas)) {
            $titulo = $linha['titulo'];
            $artista = $linha['artista'];
            $estrelas = $linha['estrelas'];

            echo "<p>$titulo ($artista) - nota $estrelas/5</p>";
        }
        ?>
    <a href="listar_favoritos.php">Ver todos os favoritos</a>
    </div>
</body>
</html>