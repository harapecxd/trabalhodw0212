<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$idusuario = $_SESSION['idusuario'];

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
    <title>Meus favoritos</title>
    <link href="style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php require_once "menu.php"; ?>

    <div class="container">
        <h2 class="mb-3">Meus favoritos</h2>

        <h4>Filmes</h4>
        <ul class="list-group mb-4">
            <?php
            if (mysqli_num_rows($filmes) == 0) {
                echo "<li class='list-group-item'>Nenhum filme favorito.</li>";
            }

            while ($filme = mysqli_fetch_array($filmes)) {
                echo "<li class='list-group-item d-flex justify-content-between'>";
                echo $filme['titulo'] . " (" . $filme['ano_lancamento'] . ") - " . $filme['estrelas'] . "/5";
                echo "<a href='editar_filme.php?id=" . $filme['idfilme'] . "'>Editar</a>";
                echo "</li>";
            }
            ?>
        </ul>

        <h4>Séries</h4>
        <ul class="list-group mb-4">
            <?php
            if (mysqli_num_rows($series) == 0) {
                echo "<li class='list-group-item'>Nenhuma série favorita.</li>";
            }

            while ($serie = mysqli_fetch_array($series)) {
                echo "<li class='list-group-item d-flex justify-content-between'>";
                echo $serie['titulo'] . " (" . $serie['ano_lancamento'] . ") - " . $serie['estrelas'] . "/5";
                echo "<a href='editar_serie.php?id=" . $serie['idserie'] . "'>Editar</a>";
                echo "</li>";
            }
            ?>
        </ul>

        <h4>Músicas</h4>
        <ul class="list-group mb-4">
            <?php
            if (mysqli_num_rows($musicas) == 0) {
                echo "<li class='list-group-item'>Nenhuma música favorita.</li>";
            }

            while ($musica = mysqli_fetch_array($musicas)) {
                echo "<li class='list-group-item d-flex justify-content-between'>";
                echo $musica['titulo'] . " - " . $musica['artista'] . " - " . $musica['estrelas'] . "/5";
                echo "<a href='editar_musica.php?id=" . $musica['idmusica'] . "'>Editar</a>";
                echo "</li>";
            }
            ?>
        </ul>
    </div>
</body>
</html>
