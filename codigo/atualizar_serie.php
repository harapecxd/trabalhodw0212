<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$idusuario = $_SESSION['idusuario'];

$idserie = $_POST['idserie'];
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

$sql = "UPDATE serie SET titulo = '$titulo', diretor = '$diretor', ano_lancamento = $ano_lancamento, dia_assistido = '$dia_assistido',
estrelas = $estrelas, review = '$review', favorito = $favorito
WHERE idserie = $idserie AND idusuario = $idusuario";

mysqli_query($conexao, $sql);

header("Location: listar_serie.php");
?>
