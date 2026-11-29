<?php

require "conexao.php";

$id = (int) $_POST["id"];
$nome = trim($_POST["nome"]);
$email = trim($_POST["email"]);
$idade = (int) $_POST["idade"];

$sql = "UPDATE alunos SET nome = :nome, email = :email, idade = :idade WHERE id = :id";

$stmt = $pdo->prepare($sql);
$stmt->bindParam(":nome", $nome);
$stmt->bindParam(":email", $email);
$stmt->bindParam(":idade", $idade);
$stmt->bindParam(":id", $id);
$stmt->execute();

header("Location: index.php");
exit;

?>
