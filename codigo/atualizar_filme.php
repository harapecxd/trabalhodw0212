<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$idusuario = $_SESSION['idusuario'];

$idfilme = $_POST['idfilme'];
$titulo = $_POST['titulo'];
$diretor = $_POST['diretor'];
$ano_lancamento = $_POST['ano_lancamento'];
$dia_assistido = $_POST['dia_assistido'];
$estrelas = $_POST['estrelas'];
$review = $_POST['review'];

if (isset($_POST['favorito'])) {
    $favorito = 1;
} else {
    $favorito = 0;
}

if (isset($_POST['generos'])) {
    $generos = implode(", ", $_POST['generos']);
} else {
    $generos = "";
}

$sql = "UPDATE filme SET titulo = '$titulo', diretor = '$diretor', ano_lancamento = $ano_lancamento, dia_assistido = '$dia_assistido',
generos = '$generos', estrelas = $estrelas, review = '$review', favorito = $favorito
WHERE idfilme = $idfilme AND idusuario = $idusuario";

mysqli_query($conexao, $sql);

header("Location: listar_filme.php");
?>
