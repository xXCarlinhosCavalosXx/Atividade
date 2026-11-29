<?php

require "conexao.php";

$nome = trim($_POST["nome"]);
$email = trim($_POST["email"]);
$idade = (int) $_POST["idade"];

$sql = "INSERT INTO alunos (nome, email, idade) VALUES (:nome, :email, :idade)";

$stmt = $pdo->prepare($sql);
$stmt->bindParam(":nome", $nome);
$stmt->bindParam(":email", $email);
$stmt->bindParam(":idade", $idade);
$stmt->execute();

header("Location: index.php");
exit;

?>
