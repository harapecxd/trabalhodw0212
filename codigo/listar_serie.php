<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$idusuario = $_SESSION['idusuario'];

$sql = "SELECT * FROM serie WHERE idusuario = $idusuario ORDER BY dia_assistido DESC";

$resultados = mysqli_query($conexao, $sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minhas séries</title>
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
    <h2>Minhas séries</h2>

    <a href="form_serie.php">Logar série</a> |
    <a href="home.php">Voltar...</a>

    <?php
    while ($linha = mysqli_fetch_array($resultados)) {
        $titulo = $linha['titulo'];
        $criador = $linha['criador'];
        $ano = $linha['ano'];
        $dia_assistido = $linha['dia_assistido'];
        $estrelas = $linha['estrelas'];
        $review = $linha['review'];
        $favorito = $linha['favorito'];

        echo "<div>";
        echo "<b>$titulo</b> ($ano)";

        if ($favorito == 1) {
            echo " - FAVORITO";
        }

        echo "<br>Criador(a): $criador";
        echo "<br>Assistido em: $dia_assistido";
        echo "<br>Nota: $estrelas/5";
        echo "<p>$review</p>";
        echo "</div>";
    }
    ?>
</body>
</html>
