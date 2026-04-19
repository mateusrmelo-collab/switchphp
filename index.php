<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>
            Mateus cyber space
        </h1>
    </header>
<main>
    <div class="caixeta">
        <h1>Calcular frete</h1>
    <form action="processa.php" method="post">
        <input name="nome" type="text" placeholder="Nome do produto">
        <input name="valor" type="number" placeholder="Valor">
        <input name="peso" type="number" placeholder="Peso (kg)"> 
        <input name="distancia" type="number" placeholder="Distancia(KM)">
        <input name="tipo" type="text" list="pi" placeholder="Tipo do produto">
        <datalist id="pi">
            <option>Normal</option>
            <option>Frágil</option>
        </datalist>
        <input name="entrega" type="text" list="pa" placeholder="Tipo de entrega">
        <datalist id="pa">
            <option>Economica</option>
            <option>Normal</option>
            <option>Expressa</option>
            <option>Retirada</option>
        </datalist>
        
        <div class="btn">
            <button type="submit">Enviar</button>
        </div>
    </form>   
    </div>    
</main>
</body>
</html>