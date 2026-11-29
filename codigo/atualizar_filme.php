<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$idusuario = $_SESSION['idusuario'];

$idfilme = $_POST['idfilme'];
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

if (isset($_POST['generos'])) {
    $generos = implode(", ", $_POST['generos']);
} else {
    $generos = "";
}

$sql = "UPDATE filme SET titulo = '$titulo', diretor = '$diretor', ano = $ano, dia_assistido = '$dia_assistido',
generos = '$generos', estrelas = $estrelas, review = '$review', favorito = $favorito
WHERE idfilme = $idfilme AND idusuario = $idusuario";

mysqli_query($conexao, $sql);

// Só troca o pôster se escolheu um arquivo novo
if ($_FILES['poster']['name'] != "") {
    $nome_arquivo = $_FILES['poster']['name'];
    $caminho_temporario = $_FILES['poster']['tmp_name'];

    $extensao = pathinfo($nome_arquivo, PATHINFO_EXTENSION);

    $novo_nome = uniqid() . "." . $extensao;

    $caminho_destino = "imagem_poster/" . $novo_nome;

    move_uploaded_file($caminho_temporario, $caminho_destino);

    $sql = "UPDATE filme SET poster = '$novo_nome' WHERE idfilme = $idfilme AND idusuario = $idusuario";

    mysqli_query($conexao, $sql);
}

header("Location: listar_filme.php");
?>
