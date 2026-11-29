<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$idusuario = $_SESSION['idusuario'];

$titulo = $_POST['titulo'];
$diretor = $_POST['diretor'];
$ano = $_POST['ano'];
$dia_assistido = $_POST['dia_assistido'];
$estrelas = $_POST['estrelas'];
$review = $_POST['review'];

if (isset($_POST['favorito'])) {
    $favorito = 1;
} else {
    $favorito = 0;
}

$sql = "INSERT INTO filme (titulo, diretor, ano, dia_assistido, estrelas, review, favorito, idusuario)
VALUES ('$titulo', '$diretor', $ano, '$dia_assistido', $estrelas, '$review', $favorito, $idusuario)";

mysqli_query($conexao, $sql);

header("Location: listar_filme.php");
?>
