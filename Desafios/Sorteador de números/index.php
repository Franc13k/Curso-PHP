<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sorteador de números</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <section>
            <h1>Sorteador de números aleatórios</h1>
            <p>Gerando número aleatório entre 1 e 100...</p>
            <?php 
                $number = rand(1,100);
                echo "<p>O número aleatório gerado foi <strong>$number</strong></p>";
            ?>
            <input type="button" name="number" style="background-color: blue;" value="Gerar outro valor" onclick="location.reload()">
        </section>
    </header>
</body>
</html>