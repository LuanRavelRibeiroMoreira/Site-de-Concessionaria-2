<?php
require "conexao.php";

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
    $link   = $_POST['link'];

    // Upload das imagens
    $imagens = [];
    foreach ($_FILES['imagens']['name'] as $i => $nomeImg) {
        $destino = "uploads/" . uniqid() . "_" . $nomeImg;
        move_uploaded_file($_FILES['imagens']['tmp_name'][$i], $destino);
        $imagens[] = $destino;
    }

    $imagensJSON = json_encode($imagens, JSON_UNESCAPED_UNICODE);

    $sql = $pdo->prepare("INSERT INTO veiculos
    (tipo, nome, ano, preco, motor, cor, quilometragem, cambio, bancos, pneus, lugares, manual_proprietario, chave, volante, revisao_geral, extras, link, imagens)
    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

    $sql->execute([$tipo, $nome, $ano, $preco, $motor, $cor, $km, $cambio, $bancos, $pneus, $lugares, $manual, $chave, $volante, $revisao, $extras, $link, $imagensJSON]);

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Adicionar Veículo</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h1>Adicionar Veículo</h1>

    <form method="POST" enctype="multipart/form-data" class="row g-3">

        <div class="col-md-6">
            <label class="form-label">Nome do Veículo</label>
            <input type="text" name="nome" class="form-control" required>
        </div>

        <div class="col-md-3">
            <label class="form-label">Tipo</label>
            <select name="tipo" class="form-control">
                <option value="carro">Carro</option>
                <option value="moto">Moto</option>
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label">Ano</label>
            <input type="text" name="ano" class="form-control">
        </div>

        <div class="col-md-3">
            <label class="form-label">Preço</label>
            <input type="text" name="preco" class="form-control">
        </div>

        <div class="col-md-3">
            <label class="form-label">Motor</label>
            <input type="text" name="motor" class="form-control">
        </div>

        <div class="col-md-3">
            <label class="form-label">Câmbio</label>
            <input type="text" name="cambio" class="form-control">
        </div>

        <div class="col-md-3">
            <label class="form-label">Cor</label>
            <input type="text" name="cor" class="form-control">
        </div>

        <div class="col-md-3">
            <label class="form-label">KM</label>
            <input type="text" name="quilometragem" class="form-control">
        </div>

        <div class="col-md-3">
            <label class="form-label">Bancos</label>
            <input type="text" name="bancos" class="form-control">
        </div>

        <div class="col-md-3">
            <label class="form-label">Pneus</label>
            <input type="text" name="pneus" class="form-control">
        </div>

        <div class="col-md-3">
            <label class="form-label">Lugares</label>
            <input type="text" name="lugares" class="form-control">
        </div>

        <div class="col-md-12">
            <label class="form-label">Extras</label>
            <textarea name="extras" class="form-control"></textarea>
        </div>

        <div class="col-md-12">
            <label class="form-label">Link do WhatsApp</label>
            <input type="text" name="link" class="form-control">
        </div>

        <div class="col-md-12">
            <label class="form-label">Imagens</label>
            <input type="file" name="imagens[]" class="form-control" multiple required>
        </div>

        <div class="col-12">
            <button class="btn btn-success">Salvar</button>
            <a href="index.php" class="btn btn-secondary">Voltar</a>
        </div>

    </form>

</div>
</body>
</html>
