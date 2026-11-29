<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$idusuario = $_SESSION['idusuario'];
$idfilme = $_GET['id'];

$sql = "SELECT * FROM filme WHERE idfilme = $idfilme AND idusuario = $idusuario";
$resultado = mysqli_query($conexao, $sql);

if (mysqli_num_rows($resultado) == 0) {
    header("Location: listar_filme.php");
    exit;
}

$linha = mysqli_fetch_array($resultado);

$titulo = $linha['titulo'];
$diretor = $linha['diretor'];
$ano = $linha['ano'];
$dia_assistido = $linha['dia_assistido'];
$estrelas = $linha['estrelas'];
$review = $linha['review'];
$favorito = $linha['favorito'];
$poster = $linha['poster'];
$generos = $linha['generos'];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar filme</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php require_once "menu.php"; ?>

    <div class="container">
        <h2 class="mb-3">Editar filme</h2>

        <form action="atualizar_filme.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="idfilme" value="<?php echo $idfilme; ?>">

        <div class="mb-3">
            <label class="form-label">Título</label>
            <input type="text" name="titulo" class="form-control" value="<?php echo $titulo; ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Diretor(a)</label>
            <input type="text" name="diretor" class="form-control" value="<?php echo $diretor; ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Ano de lançamento</label>
            <input type="number" name="ano" class="form-control" value="<?php echo $ano; ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Dia em que assistiu</label>
            <input type="date" name="dia_assistido" class="form-control" value="<?php echo $dia_assistido; ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label d-block">Pôster atual</label>
            <?php
            if ($poster != "") {
                echo "<img src='imagem_poster/$poster' width='120' class='mb-2'>";
            }
            ?>
            <input type="file" name="poster" class="form-control">
            <div class="form-text">Deixe em branco para manter o pôster atual.</div>
        </div>

        <div class="mb-3">
            <label class="form-label d-block">Gêneros</label>
            <?php
            $lista_generos = ["Ação", "Comédia", "Drama", "Terror", "Ficção científica", "Romance", "Animação", "Suspense"];

            foreach ($lista_generos as $genero) {
                if (str_contains($generos, $genero)) {
                    $marcado = "checked";
                } else {
                    $marcado = "";
                }

                echo "<label class='me-3'><input type='checkbox' name='generos[]' value='$genero' $marcado> $genero</label>";
            }
            ?>
        </div>
        <div class="mb-3">
            <label class="form-label">Nota</label>
            <select name="estrelas" class="form-select">
                <?php
                for ($i = 1; $i <= 5; $i++) {
                    if ($i == $estrelas) {
                        $selecionado = "selected";
                    } else {
                        $selecionado = "";
                    }

                    echo "<option value='$i' $selecionado>$i</option>";
                }
                ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Review</label>
            <textarea name="review" rows="5" class="form-control"><?php echo $review; ?></textarea>
        </div>

        <div class="mb-3">
            <label>
                <input type="checkbox" name="favorito" value="1" <?php if ($favorito == 1) { echo "checked"; } ?>>
                Favorito
            </label>
        </div>

        <button type="submit" class="btn btn-success">Salvar alterações</button>
        <a href="listar_filme.php" class="btn btn-secondary">Voltar</a>
    </form>
    </div>
</body>
</html>
