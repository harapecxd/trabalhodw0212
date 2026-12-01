<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$idusuario = $_SESSION['idusuario'];

$titulo = $_POST['titulo'];
$artista = $_POST['artista'];
$ano_lancamento = $_POST['ano_lancamento'];
$dia_ouvido = $_POST['dia_ouvido'];
$estrelas = $_POST['estrelas'];
$review = $_POST['review'];
$favorito = $_POST['favorito'];
$idusuario = $_SESSION['idusuario'];

if (isset($_POST['favorito'])) {
    $favorito = 1;
} else {
    $favorito = 0;
}

$sql = "INSERT INTO musica (titulo, artista, ano_lancamento, dia_ouvido, estrelas, review, favorito, idusuario)
VALUES ('$titulo', '$artista', '$ano_lancamento', '$dia_ouvido', '$estrelas', '$review', '$favorito', $idusuario)";

mysqli_query($conexao, $sql);

header("Location: listar_musica.php");
?>
