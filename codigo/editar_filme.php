<?php
// Só deixa entrar quem está logado
require_once "verificar_sessao.php";
require_once "conexao.php";

$idusuario = $_SESSION['idusuario'];

// Pega o id do filme que veio no link (editar_filme.php?id=3)
$idfilme = $_GET['id'];

// Busca o filme, só se ele for dessa pessoa
$sql = "SELECT * FROM filme WHERE idfilme = $idfilme AND idusuario = $idusuario";
$resultado = mysqli_query($conexao, $sql);

// Se não achou nenhum filme, volta para a lista
if (mysqli_num_rows($resultado) == 0) {
    header("Location: listar_filme.php");
    exit;
}

$linha = mysqli_fetch_array($resultado);

// Guarda cada dado numa variável para usar no formulário
$titulo = $linha['titulo'];
$diretor = $linha['diretor'];
$ano = $linha['ano'];
$dia_assistido = $linha['dia_assistido'];
$estrelas = $linha['estrelas'];
$review = $linha['review'];
$favorito = $linha['favorito'];
$generos = $linha['generos'];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar filme</title>
    <link href="style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php require_once "menu.php"; ?>

    <div class="container">
        <h2>Editar filme</h2>

        <form action="atualizar_filme.php" method="post" enctype="multipart/form-data">
            <!-- Campo escondido: guarda qual filme está sendo editado -->
            <input type="hidden" name="idfilme" value="<?php echo $idfilme; ?>">

            Título: <br>
            <input type="text" name="titulo" class="form-control" value="<?php echo $titulo; ?>" required> <br>

            Diretor(a): <br>
            <input type="text" name="diretor" class="form-control" value="<?php echo $diretor; ?>"> <br>

            Ano de lançamento: <br>
            <input type="number" name="ano_lancamento" class="form-control" value="<?php echo $ano_lancamento; ?>" required> <br>

            Dia em que assistiu: <br>
            <input type="date" name="dia_assistido" class="form-control" value="<?php echo $dia_assistido; ?>" required> <br>

            Gêneros: <br>
            <!-- Cada caixinha vem marcada se o gênero já está salvo no filme -->
            <label><input type="checkbox" name="generos[]" value="Ação" <?php if (str_contains($generos, "Ação")) { echo "checked"; } ?>> Ação</label>
            <label><input type="checkbox" name="generos[]" value="Comédia" <?php if (str_contains($generos, "Comédia")) { echo "checked"; } ?>> Comédia</label>
            <label><input type="checkbox" name="generos[]" value="Drama" <?php if (str_contains($generos, "Drama")) { echo "checked"; } ?>> Drama</label>
            <label><input type="checkbox" name="generos[]" value="Terror" <?php if (str_contains($generos, "Terror")) { echo "checked"; } ?>> Terror</label>
            <label><input type="checkbox" name="generos[]" value="Ficção científica" <?php if (str_contains($generos, "Ficção científica")) { echo "checked"; } ?>> Ficção científica</label>
            <label><input type="checkbox" name="generos[]" value="Romance" <?php if (str_contains($generos, "Romance")) { echo "checked"; } ?>> Romance</label>
            <label><input type="checkbox" name="generos[]" value="Animação" <?php if (str_contains($generos, "Animação")) { echo "checked"; } ?>> Animação</label>
            <label><input type="checkbox" name="generos[]" value="Suspense" <?php if (str_contains($generos, "Suspense")) { echo "checked"; } ?>> Suspense</label>
            <br><br>

            Nota (de 1 a 5): <br>
            <input type="number" name="estrelas" class="form-control" min="1" max="5" value="<?php echo $estrelas; ?>" required> <br>

            Review: <br>
            <textarea name="review" rows="5" class="form-control"><?php echo $review; ?></textarea> <br>

            <label>
                <input type="checkbox" name="favorito" value="1" <?php if ($favorito == 1) { echo "checked"; } ?>>
                Favorito
            </label> <br><br>

            <button type="submit" class="btn btn-success">Salvar alterações</button>
            <a href="listar_filme.php">Voltar</a>
        </form>
    </div>
</body>
</html>