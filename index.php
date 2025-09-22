<?php

declare(strict_types=1);

require_once 'BoletoBancoBrasil.php';

$boleto = new BoletoBancoBrasil(15.50, '2025-12-31');

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Detalhes do Boleto</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .boleto-container { border: 1px solid #ccc; padding: 15px; border-radius: 5px; max-width: 500px; }
        h1 { font-size: 1.5em; }
        p { margin: 5px 0; }
    </style>
</head>
<body>
    <div class="boleto-container">
        <h1>Detalhes do Boleto Gerado</h1>
        <p><strong>Código de Barras:</strong> <?php echo $boleto->gerarCodigoBarras(); ?></p>
        <hr>
        <div><strong>Visualização:</strong> <?php echo $boleto->renderizar('html'); ?></div>
    </div>
</body>
</html>
