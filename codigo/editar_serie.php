<?php
// Só deixa entrar quem está logado
require_once "verificar_sessao.php";
require_once "conexao.php";

$idusuario = $_SESSION['idusuario'];

// Pega o id da série que veio no link (editar_serie.php?id=3)
$idserie = $_GET['id'];

// Busca a série, só se ela for dessa pessoa
$sql = "SELECT * FROM serie WHERE idserie = $idserie AND idusuario = $idusuario";
$resultado = mysqli_query($conexao, $sql);

// Se não achou nenhuma série, volta para a lista
if (mysqli_num_rows($resultado) == 0) {
    header("Location: listar_serie.php");
    exit;
}

$linha = mysqli_fetch_array($resultado);

// Guarda cada dado numa variável para usar no formulário
$titulo = $linha['titulo'];
$diretor = $linha['diretor'];
$ano_lancamento = $linha['ano_lancamento'];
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
    <link  href="style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php require_once "menu.php"; ?>

    <div class="container">
        <h2>Editar série</h2>

        <form action="atualizar_serie.php" method="post">
            <!-- Campo escondido: guarda qual série está sendo editada -->
            <input type="hidden" name="idserie" value="<?php echo $idserie; ?>">

            Título: <br>
            <input type="text" name="titulo" class="form-control" value="<?php echo $titulo; ?>" required> <br>

            Diretor(a): <br>
            <input type="text" name="diretor" class="form-control" value="<?php echo $diretor; ?>"> <br>

            Ano de lançamento: <br>
            <input type="number" name="ano_lancamento" class="form-control" value="<?php echo $ano_lancamento; ?>" required> <br>

            Dia em que assistiu: <br>
            <input type="date" name="dia_assistido" class="form-control" value="<?php echo $dia_assistido; ?>" required> <br>

            Nota (de 1 a 5): <br>
            <input type="number" name="estrelas" class="form-control" min="1" max="5" value="<?php echo $estrelas; ?>" required> <br>

            Review: <br>
            <textarea name="review" rows="5" class="form-control"><?php echo $review; ?></textarea> <br>

            <label>
                <input type="checkbox" name="favorito" value="1" <?php if ($favorito == 1) { echo "checked"; } ?>>
                Favorito
            </label> <br><br>

            <button type="submit" class="btn btn-success">Salvar alterações</button>
            <a href="listar_serie.php">Voltar</a>
        </form>
    </div>
</body>
</html>