<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$idusuario = $_SESSION['idusuario'];

$nome = $_POST['nome'];
$user = $_POST['user'];
$email = $_POST['email'];

// Vê se outra pessoa já usa esse e-mail ou usuário
$sql_busca = "SELECT * FROM usuario WHERE (email = '$email' OR user = '$user') AND idusuario != $idusuario";
$busca = mysqli_query($conexao, $sql_busca);

if (mysqli_num_rows($busca) > 0) {
    header("Location: editar_usuario.php?erro=1");
    exit;
}

$sql = "UPDATE usuario SET nome = '$nome', user = '$user', email = '$email' WHERE idusuario = $idusuario";

mysqli_query($conexao, $sql);

$_SESSION['nome'] = $nome;
$_SESSION['user'] = $user;

// Só troca a foto se escolheu um arquivo novo
if ($_FILES['foto']['name'] != "") {
    $nome_arquivo = $_FILES['foto']['name'];
    $caminho_temporario = $_FILES['foto']['tmp_name'];

    $extensao = pathinfo($nome_arquivo, PATHINFO_EXTENSION);

    $novo_nome = uniqid() . "." . $extensao;

    $caminho_destino = "imagem_usuario/" . $novo_nome;

    move_uploaded_file($caminho_temporario, $caminho_destino);

    $sql = "UPDATE usuario SET foto = '$novo_nome' WHERE idusuario = $idusuario";

    mysqli_query($conexao, $sql);

    $_SESSION['foto'] = $novo_nome;
}

header("Location: home.php");
?>
