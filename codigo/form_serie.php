<?php
require_once "verificar_sessao.php";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logar série</title>
</head>
<body>
    <h2>Logar série</h2>

    <form action="salvar_serie.php" method="post">
        Título: <br>
        <input type="text" name="titulo" required> <br><br>

        Criador(a): <br>
        <input type="text" name="criador"> <br><br>

        Ano de lançamento: <br>
        <input type="number" name="ano" required> <br><br>

        Dia em que assistiu: <br>
        <input type="date" name="dia_assistido" required> <br><br>

        Nota: <br>
        <select name="estrelas">
            <option value="1">1 estrela</option>
            <option value="2">2 estrelas</option>
            <option value="3">3 estrelas</option>
            <option value="4">4 estrelas</option>
            <option value="5">5 estrelas</option>
        </select> <br><br>

        Review: <br>
        <textarea name="review" rows="5" cols="40"></textarea> <br><br>

        <input type="checkbox" name="favorito" value="1"> Favorito <br><br>

        <input type="submit" value="Salvar">
        <a href="home.php">Voltar...</a>
    </form>
</body>
</html>
