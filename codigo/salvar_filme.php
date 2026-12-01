<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$idusuario = $_SESSION['idusuario'];
$titulo = $_POST['titulo'];
$diretor = $_POST['diretor'];
$ano_lancamento = $_POST['ano_lancamento'];
$dia_assistido = $_POST['dia_assistido'];

$generos = implode(", ", $_POST['generos']);

$estrelas = $_POST['estrelas'];
$review = $_POST['review'];

if (isset($_POST['favorito'])) {
    $favorito = 1;
} else {
    $favorito = 0;
}

$sql = "INSERT INTO filme (titulo, diretor, ano_lancamento, dia_assistido, generos, estrelas, review, favorito, idusuario)
VALUES ('$titulo', '$diretor', '$ano_lancamento', '$dia_assistido', '$generos', '$estrelas', '$review', '$favorito', '$idusuario')";

mysqli_query($conexao, $sql);

header("Location: listar_filme.php");
exit;
?>
