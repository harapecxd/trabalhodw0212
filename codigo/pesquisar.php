<?php
// Só deixa entrar quem está logado
require_once "verificar_sessao.php";
require_once "conexao.php";

$idusuario = $_SESSION['idusuario'];

// Pega o que a pessoa digitou. Se não digitou nada, fica vazio
$valor = "";

if (isset($_GET['valor'])) {
    $valor = $_GET['valor'];
}

// O LIKE com % procura o texto em qualquer parte do campo
$sql_filmes = "SELECT * FROM filme WHERE idusuario = $idusuario
AND (titulo LIKE '%$valor%' OR diretor LIKE '%$valor%' OR generos LIKE '%$valor%')";
$filmes = mysqli_query($conexao, $sql_filmes);

$sql_series = "SELECT * FROM serie WHERE idusuario = $idusuario
AND (titulo LIKE '%$valor%' OR diretor LIKE '%$valor%')";
$series = mysqli_query($conexao, $sql_series);

$sql_musicas = "SELECT * FROM musica WHERE idusuario = $idusuario
AND (titulo LIKE '%$valor%' OR artista LIKE '%$valor%')";
$musicas = mysqli_query($conexao, $sql_musicas);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesquisar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php require_once "menu.php"; ?>

    <div class="container">
        <h2>Pesquisar</h2>

        <form action="pesquisar.php" method="get">
            <input type="text" name="valor" class="form-control mb-2" placeholder="Título, diretor, artista, gênero..." value="<?php echo $valor; ?>">
            <button type="submit" class="btn btn-primary">Pesquisar</button>
        </form>

        <h4 class="mt-4">Filmes</h4>
        <?php
        while ($linha = mysqli_fetch_array($filmes)) {
            $idfilme = $linha['idfilme'];
            $titulo = $linha['titulo'];
            $ano_lancamento = $linha['ano_lancamento'];
            $estrelas = $linha['estrelas'];

            echo "<p>$titulo ($ano_lancamento) - nota = str_repeat("★", $estrelas) . str_repeat("☆", 5 - $estrelas); <a href='editar_filme.php?id=$idfilme'>Editar</a></p>";
        }
        ?>

        <h4 class="mt-4">Séries</h4>
        <?php
        while ($linha = mysqli_fetch_array($series)) {
            $idserie = $linha['idserie'];
            $titulo = $linha['titulo'];
            $ano_lancamento = $linha['ano_lancamento'];
            $estrelas = $linha['estrelas'];

            echo "<p>$titulo ($ano_lancamento) - nota = str_repeat("★", $estrelas) . str_repeat("☆", 5 - $estrelas); <a href='editar_serie.php?id=$idserie'>Editar</a></p>";
        }
        ?>

        <h4 class="mt-4">Músicas</h4>
        <?php
        while ($linha = mysqli_fetch_array($musicas)) {
            $idmusica = $linha['idmusica'];
            $titulo = $linha['titulo'];
            $artista = $linha['artista'];
            $estrelas = $linha['estrelas'];

            echo "<p>$titulo ($artista) - nota = str_repeat("★", $estrelas) . str_repeat("☆", 5 - $estrelas); <a href='editar_musica.php?id=$idmusica'>Editar</a></p>";
        }
        ?>
    </div>
</body>
</html>