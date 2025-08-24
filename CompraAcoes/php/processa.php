<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once '../php/Cliente.php';
$cpf = $_POST['cpf'];
$codigo = $_POST['codigo'];
$quantidade = $_POST['quantidade'];

$compra = new CompraAcao();
$compra->__setCpf($cpf);
$compra->__setCodigoAcao($codigo);
$compra->__setQuantidade($quantidade);
$taxa = $compra->calcularTaxa();
$total = $compra->calcularTotal();
// $compra->mostrarDetalhes();

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado da Compra</title>
    <link rel="stylesheet" href="../css/estilo.css"> <!-- Se tiver um CSS externo -->
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .resultado {
            background: white;
            padding: 30px;
            border-radius: 12px;
            width: 350px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }
        .resultado h1 {
            text-align: center;
            color: #007BFF;
            margin-bottom: 20px;
        }
        .resultado p {
            font-size: 16px;
            margin: 8px 0;
            color: #333;
        }
        .resultado .total {
            font-weight: bold;
            font-size: 18px;
            color: #28a745;
        }
        .voltar {
            display: block;
            text-align: center;
            margin-top: 20px;
            padding: 10px;
            background: #007BFF;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }
        .voltar:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
    <div class="resultado">
        <h1>Resultado da Compra</h1>
        <p><strong>CPF:</strong> <?= htmlspecialchars($compra->getCpf()) ?></p>
        <p><strong>Código da Ação:</strong> <?= htmlspecialchars($compra->getCodigoAcao()) ?></p>
        <p><strong>Quantidade:</strong> <?= htmlspecialchars($compra->getQuantidade()) ?></p>
        <p><strong>Valor da Ação:</strong> R$ <?= number_format($compra->getValorAcao(), 2, ',', '.') ?></p>
        <p><strong>Taxa de Compra:</strong> R$ <?= number_format($taxa, 2, ',', '.') ?></p>
        <p class="total"><strong>Total a Pagar:</strong> R$ <?= number_format($total, 2, ',', '.') ?></p>
        <a class="voltar" href="../html/form.html">Voltar</a>
    </div>
</body>
</html>