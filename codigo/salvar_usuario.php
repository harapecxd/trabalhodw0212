<?php
require_once "conexao.php";

$nome = $_POST['nome'];
$user = $_POST['user'];
$email = $_POST['email'];
$senha = $_POST['senha'];

$senha_nova = password_hash($senha, PASSWORD_DEFAULT);

$nome_arquivo = $_FILES['foto']['name'];
$caminho_temporario = $_FILES['foto']['tmp_name'];

$extensao = pathinfo($nome_arquivo, PATHINFO_EXTENSION);

$novo_nome = uniqid() . "." . $extensao;

$caminho_destino = "imagem_usuario/" . $novo_nome;

move_uploaded_file($caminho_temporario, $caminho_destino);

$sql = "INSERT INTO usuario (nome, user, email, senha, foto) VALUES ('$nome', '$user', '$email', '$senha_nova', '$novo_nome')";


mysqli_query($conexao, $sql);

header("Location: index.php");
?>