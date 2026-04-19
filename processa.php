<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RESULTADO</title>
    <link rel="stylesheet" href="processa.css">
</head>
<body>
    <div class="caixa">
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = $_POST['nome'] ?? '';
    $valor = isset($_POST['valor']) ? (float) $_POST['valor'] : 0;
    $peso = isset($_POST['peso']) ? (float) $_POST['peso'] : 0;
    $distancia = isset($_POST['distancia']) ? (float) $_POST['distancia'] : 0;

    $tipo = strtolower($_POST['tipo'] ?? '');
    $entrega = strtolower($_POST['entrega'] ?? '');

    $frete_peso = 0;
    $frete_distancia = 0;
    $base = 50;
    $var = 0;
    $resultado = 0;

    switch($entrega) {
        case 'economica':
            if ($peso <= 5) $frete_peso = 10;
            else $frete_peso = 20;

            if ($distancia > 100) $frete_distancia += 10;
            break;

        case 'normal':
            if ($peso <= 5) $frete_peso = 20;
            elseif ($peso <= 10) $frete_peso = 35;
            else $frete_peso = 50;

            if ($distancia > 100) $frete_distancia += 15;
            break;

        case 'expressa':
            if ($peso > 10) $base += 20;
            if ($distancia > 100) $frete_distancia = 20;
            break;
        default:
            $entrega = 'inválido';
            break;
    }
    switch($tipo) {
        case 'frágil':
            $var = 15;
            break;

        case 'normal':
            $var = 0;
            break;

        default:
            $var = 0; 
            break;
    }
    if ($valor > 500) {
        $frete_distancia = 0;
        $frete_peso = 0;
    }
    $resultado = $valor + $frete_peso + $frete_distancia + $var;
    if (
        empty($_POST['nome']) ||
        empty($_POST['valor']) ||
        empty($_POST['peso']) ||
        empty($_POST['distancia']) ||
        empty($_POST['tipo']) ||
        empty($_POST['entrega'])
    ) {
        echo "<div class='erro'>Preencha todos os campos!</div>";
    } else {
        echo "<h2>NOTA FISCAL</h2>";

        echo "<div class='linha'><span>Produto:</span><span>$nome</span></div>";
        echo "<div class='linha'><span>Entrega:</span><span>$entrega</span></div>";
        echo "<div class='linha'><span>Tipo:</span><span>$tipo</span></div>";
        echo "<div class='linha'><span>Valor do produto:</span><span>R$ $valor</span></div>";
        echo "<div class='linha'><span>Frete Peso:</span><span>R$ $frete_peso</span></div>";
        echo "<div class='linha'><span>Distância:</span><span>R$ $frete_distancia</span></div>";
        echo "<div class='linha'><span>Adicional:</span><span>R$ $var</span></div>";

        echo "<div class='total'>Total: R$ $resultado</div>";
    }
}
?>
    </div>
</body>
</html>