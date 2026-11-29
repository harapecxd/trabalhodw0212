<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$idusuario = $_SESSION['idusuario'];
$idmusica = $_GET['id'];

$sql = "SELECT * FROM musica WHERE idmusica = $idmusica AND idusuario = $idusuario";
$resultado = mysqli_query($conexao, $sql);

if (mysqli_num_rows($resultado) == 0) {
    header("Location: listar_musica.php");
    exit;
}

$linha = mysqli_fetch_array($resultado);

$titulo = $linha['titulo'];
$artista = $linha['artista'];
$ano = $linha['ano'];
$dia_ouvido = $linha['dia_ouvido'];
$estrelas = $linha['estrelas'];
$review = $linha['review'];
$favorito = $linha['favorito'];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar música</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php require_once "menu.php"; ?>

    <div class="container">
        <h2 class="mb-3">Editar música</h2>

        <form action="atualizar_musica.php" method="post">
            <input type="hidden" name="idmusica" value="<?php echo $idmusica; ?>">

        <div class="mb-3">
            <label class="form-label">Título</label>
            <input type="text" name="titulo" class="form-control" value="<?php echo $titulo; ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Artista</label>
            <input type="text" name="artista" class="form-control" value="<?php echo $artista; ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Ano de lançamento</label>
            <input type="number" name="ano" class="form-control" value="<?php echo $ano; ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Dia em que ouviu</label>
            <input type="date" name="dia_ouvido" class="form-control" value="<?php echo $dia_ouvido; ?>" required>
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
        <a href="listar_musica.php" class="btn btn-secondary">Voltar</a>
    </form>
    </div>
</body>
</html>
