<?php
require "conexao.php";

$id = $_GET['id'];

$pdo->query("DELETE FROM veiculos WHERE id = $id");

header("Location: index.php");
exit;
?>
