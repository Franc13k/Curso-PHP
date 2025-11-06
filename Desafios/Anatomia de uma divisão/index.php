<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anatomia de uma divisão</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <?php 
            $valordividendo = $_GET['dividendo'] ?? 0;
            $valordivisor = $_GET['divisor'] ?? 0;
        ?>
        <h1>Anatomia de uma divisão</h1>
        <form action="<?=$_SERVER['PHP_SELF'] ?>" method="get">
            <label for="dividendo">Dividendo</label>
            <input type="number" name="dividendo" id="dividendo" value="<?=$valordividendo?>">
            <label for="divisor">Divisor</label>
            <input type="number" name="divisor" id="divisor" value="<?= $valordivisor?>">
            <input type="submit" name="Analisar">
        </form>
    </main>

    <section id="resultado">
        <h2>Estrutura da Divisão</h2>
        <?php 
            $divisao = intdiv($valordividendo,$valordivisor);
            $restodiv = $valordividendo % $valordivisor;

            echo "<p>O resultado de <strong>$valordividendo</strong> dividido por <strong>$valordivisor</strong> é igual a <strong>$divisao</strong> e o resto da divisão é <strong>$restodiv</strong></p>"

        ?>
    </section>
</body>
</html>