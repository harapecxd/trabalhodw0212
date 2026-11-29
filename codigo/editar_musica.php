<?php
// Só deixa entrar quem está logado
require_once "verificar_sessao.php";
require_once "conexao.php";

$idusuario = $_SESSION['idusuario'];

// Pega o id da música que veio no link (editar_musica.php?id=3)
$idmusica = $_GET['id'];

// Busca a música, só se ela for dessa pessoa
$sql = "SELECT * FROM musica WHERE idmusica = $idmusica AND idusuario = $idusuario";
$resultado = mysqli_query($conexao, $sql);

// Se não achou nenhuma música, volta para a lista
if (mysqli_num_rows($resultado) == 0) {
    header("Location: listar_musica.php");
    exit;
}

$linha = mysqli_fetch_array($resultado);

// Guarda cada dado numa variável para usar no formulário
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
        <h2>Editar música</h2>

        <form action="atualizar_musica.php" method="post">
            <!-- Campo escondido: guarda qual música está sendo editada -->
            <input type="hidden" name="idmusica" value="<?php echo $idmusica; ?>">

            Título: <br>
            <input type="text" name="titulo" class="form-control" value="<?php echo $titulo; ?>" required> <br>

            Artista: <br>
            <input type="text" name="artista" class="form-control" value="<?php echo $artista; ?>"> <br>

            Ano de lançamento: <br>
            <input type="number" name="ano" class="form-control" value="<?php echo $ano; ?>" required> <br>

            Dia em que ouviu: <br>
            <input type="date" name="dia_ouvido" class="form-control" value="<?php echo $dia_ouvido; ?>" required> <br>

            Nota (de 1 a 5): <br>
            <input type="number" name="estrelas" class="form-control" min="1" max="5" value="<?php echo $estrelas; ?>" required> <br>

            Review: <br>
            <textarea name="review" rows="5" class="form-control"><?php echo $review; ?></textarea> <br>

            <label>
                <input type="checkbox" name="favorito" value="1" <?php if ($favorito == 1) { echo "checked"; } ?>>
                Favorito
            </label> <br><br>

            <button type="submit" class="btn btn-success">Salvar alterações</button>
            <a href="listar_musica.php">Voltar</a>
        </form>
    </div>
</body>
</html>