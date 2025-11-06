<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conversor de moedas v1.0</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <section>
            <h1>Conversor de Moedas v1.0</h1>
            <?php 
                $real = $_GET["reais"];
                $convertDolar = $real / 5.36;
                echo "<p>Seus <strong>R$ $real</strong> equivalem a <strong>US$ $convertDolar</strong></p>";
                echo "<p>*<strong>Cotação fixa de R$5,36</strong> informada diretamente no código</p>";
            ?>
            <input type="button" value="Voltar" onclick="javascript:history.go(-1)" style="background-color: blue;">
            
        </section>
    </header>
</body>
</html>