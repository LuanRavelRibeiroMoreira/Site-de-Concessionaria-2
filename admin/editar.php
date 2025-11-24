<?php
require "conexao.php";

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);

// Buscar veículo
$sql = $pdo->prepare("SELECT * FROM veiculos WHERE id = ?");
$sql->execute([$id]);
$veiculo = $sql->fetch(PDO::FETCH_ASSOC);

if (!$veiculo) {
    die("Veículo não encontrado.");
}

$imagens = json_decode($veiculo['imagens'], true);

// =========================
// SALVAR ALTERAÇÕES
// =========================
if ($_POST) {

    $nome  = $_POST['nome'];
    $tipo  = $_POST['tipo'];
    $ano   = $_POST['ano'];
    $preco = $_POST['preco'];
    $motor = $_POST['motor'];
    $cor   = $_POST['cor'];
    $km    = $_POST['quilometragem'];
    $cambio = $_POST['cambio'];
    $bancos = $_POST['bancos'];
    $pneus = $_POST['pneus'];
    $lugares = $_POST['lugares'];
    $manual = $_POST['manual_proprietario'];
    $chave = $_POST['chave'];
    $volante = $_POST['volante'];
    $revisao = $_POST['revisao_geral'];
    $extras = $_POST['extras'];
    $link = $_POST['link'];

    // Remover imagens selecionadas
    if (isset($_POST['removerImagem'])) {
        foreach ($_POST['removerImagem'] as $rem) {
            if (file_exists($rem)) {
                unlink($rem);
            }
            $imagens = array_filter($imagens, fn($i) => $i !== $rem);
        }
    }

    // Upload de NOVAS imagens
    if (!empty($_FILES['imagens']['name'][0])) {

        foreach ($_FILES['imagens']['name'] as $i => $nomeImg) {
            $destino = "uploads/" . uniqid() . "_" . $nomeImg;
            move_uploaded_file($_FILES['imagens']['tmp_name'][$i], $destino);
            $imagens[] = $destino;
        }
    }

    // Salvar JSON atualizado
    $imagensJSON = json_encode(array_values($imagens), JSON_UNESCAPED_UNICODE);

    // Atualizar banco
    $update = $pdo->prepare("UPDATE veiculos SET
        tipo=?, nome=?, ano=?, preco=?, motor=?, cor=?, quilometragem=?, cambio=?, bancos=?, pneus=?, lugares=?, manual_proprietario=?, chave=?, volante=?, revisao_geral=?, extras=?, link=?, imagens=?
        WHERE id=?");

    $update->execute([
        $tipo, $nome, $ano, $preco, $motor, $cor, $km, $cambio, $bancos, $pneus, $lugares,
        $manual, $chave, $volante, $revisao, $extras, $link,
        $imagensJSON,
        $id
    ]);

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Veículo</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">

    <h1 class="mb-4">Editar Veículo</h1>

    <form method="POST" enctype="multipart/form-data" class="row g-3">

        <!-- Nome -->
        <div class="col-md-6">
            <label class="form-label">Nome do Veículo</label>
            <input type="text" name="nome" value="<?= $veiculo['nome'] ?>" class="form-control">
        </div>

        <!-- Tipo -->
        <div class="col-md-3">
            <label class="form-label">Tipo</label>
            <select name="tipo" class="form-control">
                <option value="carro" <?= $veiculo['tipo'] === "carro" ? "selected" : "" ?>>Carro</option>
                <option value="moto" <?= $veiculo['tipo'] === "moto" ? "selected" : "" ?>>Moto</option>
            </select>
        </div>

        <!-- Ano -->
        <div class="col-md-3">
            <label class="form-label">Ano</label>
            <input type="text" name="ano" value="<?= $veiculo['ano'] ?>" class="form-control">
        </div>

        <!-- Preço -->
        <div class="col-md-3">
            <label class="form-label">Preço</label>
            <input type="text" name="preco" value="<?= $veiculo['preco'] ?>" class="form-control">
        </div>

        <!-- Motor -->
        <div class="col-md-3">
            <label class="form-label">Motor</label>
            <input type="text" name="motor" value="<?= $veiculo['motor'] ?>" class="form-control">
        </div>

        <!-- Câmbio -->
        <div class="col-md-3">
            <label class="form-label">Câmbio</label>
            <input type="text" name="cambio" value="<?= $veiculo['cambio'] ?>" class="form-control">
        </div>

        <!-- Cor -->
        <div class="col-md-3">
            <label class="form-label">Cor</label>
            <input type="text" name="cor" value="<?= $veiculo['cor'] ?>" class="form-control">
        </div>

        <!-- Quilometragem -->
        <div class="col-md-3">
            <label class="form-label">KM</label>
            <input type="text" name="quilometragem" value="<?= $veiculo['quilometragem'] ?>" class="form-control">
        </div>

        <!-- Bancos -->
        <div class="col-md-3">
            <label class="form-label">Bancos</label>
            <input type="text" name="bancos" valu
