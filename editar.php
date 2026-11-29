<?php

require "conexao.php";

$id = (int) $_GET["id"];

$sql = "SELECT * FROM alunos WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(":id", $id);
$stmt->execute();
$aluno = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$aluno) {
    die("Aluno não encontrado. <a href='index.php'>Voltar</a>");
}

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Aluno</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Editar Aluno</h1>

    <form action="atualizar.php" method="POST">
        <input type="hidden" name="id" value="<?= $aluno["id"] ?>">

        <label>Nome:</label>
        <input type="text" name="nome" value="<?= htmlspecialchars($aluno["nome"]) ?>" required>

        <label>E-mail:</label>
        <input type="email" name="email" value="<?= htmlspecialchars($aluno["email"]) ?>" required>

        <label>Idade:</label>
        <input type="number" name="idade" min="1" value="<?= $aluno["idade"] ?>" required>

        <button type="submit">Salvar</button>
        <a href="index.php">Voltar</a>
    </form>

</body>
</html>
