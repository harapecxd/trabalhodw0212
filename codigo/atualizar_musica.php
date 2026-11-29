<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$idusuario = $_SESSION['idusuario'];

$idmusica = $_POST['idmusica'];
$titulo = $_POST['titulo'];
$artista = $_POST['artista'];
$ano = $_POST['ano'];
$dia_ouvido = $_POST['dia_ouvido'];
$estrelas = $_POST['estrelas'];
$review = $_POST['review'];

if (isset($_POST['favorito'])) {
    $favorito = 1;
} else {
    $favorito = 0;
}

$sql = "UPDATE musica SET titulo = '$titulo', artista = '$artista', ano = $ano, dia_ouvido = '$dia_ouvido',
estrelas = $estrelas, review = '$review', favorito = $favorito
WHERE idmusica = $idmusica AND idusuario = $idusuario";

mysqli_query($conexao, $sql);

header("Location: listar_musica.php");
?>
