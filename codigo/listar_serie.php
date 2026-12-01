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
    <link href="style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php require_once "menu.php"; ?>

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Minhas séries</h2>
            <a href="form_serie.php" class="btn btn-success">+ Logar série</a>
        </div>

        <?php
        if (mysqli_num_rows($resultados) == 0) {
            echo "<p>Você ainda não logou nada aqui.</p>";
        }

        while ($linha = mysqli_fetch_array($resultados)) {
            $idserie = $linha['idserie'];
            $titulo = $linha['titulo'];
            $diretor = $linha['diretor'];
            $ano_lancamento = $linha['ano_lancamento'];
            $dia_assistido = $linha['dia_assistido'];
            $estrelas = $linha['estrelas'];
            $review = $linha['review'];
            $favorito = $linha['favorito'];

            echo "<div class='card mb-3'>";
            echo "<div class='row g-0'>";

            echo "<div class='col'>";
            echo "<div class='card-body'>";
            echo "<h5 class='card-title'>$titulo ($ano_lancamento)</h5>";

            if ($favorito == 1) {
                echo "<span class='badge bg-danger mb-2'>Favorito</span>";
            }

            echo "<p class='mb-1'>Diretor(a): $diretor</p>";
            echo "<p class='mb-1'>Assistido em: $dia_assistido</p>";
            echo "<p class='mb-1'>Nota: $estrelas/5</p>";
            echo "<p class='mt-2'>$review</p>";
            echo "<a href='editar_serie.php?id=$idserie' class='btn btn-sm btn-primary'>Editar</a>";
            echo "</div>";
            echo "</div>";
            echo "</div>";
            echo "</div>";
        }
        ?>
    </div>
</body>
</html>
