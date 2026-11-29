<?php

require "conexao.php";

$sql = "SELECT * FROM alunos ORDER BY id";
$stmt = $pdo->query($sql);
$alunos = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Alunos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Cadastro de Alunos</h1>

    <p><a class="botao" href="cadastrar.html">+ Novo aluno</a></p>

    <table>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>E-mail</th>
            <th>Idade</th>
            <th>Ações</th>
        </tr>

        <?php if (count($alunos) == 0): ?>
            <tr>
                <td colspan="5">Nenhum aluno cadastrado.</td>
            </tr>
        <?php endif; ?>

        <?php foreach ($alunos as $aluno): ?>
            <tr>
                <td><?= $aluno["id"] ?></td>
                <td><?= htmlspecialchars($aluno["nome"]) ?></td>
                <td><?= htmlspecialchars($aluno["email"]) ?></td>
                <td><?= $aluno["idade"] ?></td>
                <td>
                    <a class="botao" href="editar.php?id=<?= $aluno["id"] ?>">Editar</a>
                    <a class="botao excluir" href="excluir.php?id=<?= $aluno["id"] ?>"
                       onclick="return confirm('Deseja realmente excluir este aluno?');">Excluir</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

</body>
</html>
