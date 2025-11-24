<?php
// api/listar.php
header('Content-Type: application/json; charset=utf-8');

$pdo = new PDO('mysql:host=127.0.0.1;dbname=loja;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);

$stmt = $pdo->query("SELECT * FROM veiculos ORDER BY id DESC");
$veiculos = [];

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    // decodificar imagens que estão como JSON no DB
    $row['imagens'] = json_decode($row['imagens'], true);
    // remove campos de timestamps caso não queira expor
    unset($row['criado_em']);
    unset($row['atualizado_em']);
    $veiculos[] = $row;
}

echo json_encode(['veiculos' => $veiculos], JSON_UNESCAPED_UNICODE);
