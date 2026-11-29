<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$idusuario = $_SESSION['idusuario'];
$idserie = $_GET['id'];

$sql = "SELECT * FROM serie WHERE idserie = $idserie AND idusuario = $idusuario";
$resultado = mysqli_query($conexao, $sql);

if (mysqli_num_rows($resultado) == 0) {
    header("Location: listar_serie.php");
    exit;
}

$linha = mysqli_fetch_array($resultado);

$titulo = $linha['titulo'];
$criador = $linha['criador'];
$ano = $linha['ano'];
$dia_assistido = $linha['dia_assistido'];
$estrelas = $linha['estrelas'];
$review = $linha['review'];
$favorito = $linha['favorito'];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar série</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php require_once "menu.php"; ?>

    <div class="container">
        <h2 class="mb-3">Editar série</h2>

        <form action="atualizar_serie.php" method="post">
            <input type="hidden" name="idserie" value="<?php echo $idserie; ?>">

        <div class="mb-3">
            <label class="form-label">Título</label>
            <input type="text" name="titulo" class="form-control" value="<?php echo $titulo; ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Criador(a)</label>
            <input type="text" name="criador" class="form-control" value="<?php echo $criador; ?>">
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
        <a href="listar_serie.php" class="btn btn-secondary">Voltar</a>
    </form>
    </div>
</body>
</html>
