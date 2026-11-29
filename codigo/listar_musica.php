<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$idusuario = $_SESSION['idusuario'];

$sql = "SELECT * FROM musica WHERE idusuario = $idusuario ORDER BY dia_ouvido DESC";

$resultados = mysqli_query($conexao, $sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minhas músicas</title>
    <style>
        div {
            border-style: solid;
            padding: 10px;
            margin: 10px;
            width: 400px;
        }
    </style>
</head>
<body>
    <h2>Minhas músicas</h2>

    <a href="form_musica.php">Logar música</a> |
    <a href="home.php">Voltar...</a>

    <?php
    while ($linha = mysqli_fetch_array($resultados)) {
        $titulo = $linha['titulo'];
        $artista = $linha['artista'];
        $ano = $linha['ano'];
        $dia_ouvido = $linha['dia_ouvido'];
        $estrelas = $linha['estrelas'];
        $review = $linha['review'];
        $favorito = $linha['favorito'];

        echo "<div>";
        echo "<b>$titulo</b> ($ano)";

        if ($favorito == 1) {
            echo " - FAVORITO";
        }

        echo "<br>Artista: $artista";
        echo "<br>Ouvido em: $dia_ouvido";
        echo "<br>Nota: $estrelas/5";
        echo "<p>$review</p>";
        echo "</div>";
    }
    ?>
</body>
</html>
