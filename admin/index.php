<?php
require "conexao.php";
$veiculos = $pdo->query("SELECT * FROM veiculos ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Painel Admin - Veículos</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h1 class="mb-4">Painel Administrativo</h1>

    <a href="adicionar.php" class="btn btn-primary mb-3">+ Adicionar Veículo</a>

    <div class="card">
        <div class="card-header">
            Lista de Veículos
        </div>

        <table class="table table-striped table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Tipo</th>
                    <th>Ano</th>
                    <th>Preço</th>
                    <th>Ações</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($veiculos as $v): ?>
                <tr>
                    <td><?= $v['id'] ?></td>
                    <td><?= $v['nome'] ?></td>
                    <td><?= strtoupper($v['tipo']) ?></td>
                    <td><?= $v['ano'] ?></td>
                    <td><?= $v['preco'] ?></td>
                    <td>
                        <a href="editar.php?id=<?= $v['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="remover.php?id=<?= $v['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Remover este veículo?')">Excluir</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>

        </table>
    </div>
</div>

</body>
</html>
