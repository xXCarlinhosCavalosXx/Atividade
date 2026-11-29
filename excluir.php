<?php

require "conexao.php";

$id = (int) $_GET["id"];

$sql = "DELETE FROM alunos WHERE id = :id";

$stmt = $pdo->prepare($sql);
$stmt->bindParam(":id", $id);
$stmt->execute();

header("Location: index.php");
exit;

?>
