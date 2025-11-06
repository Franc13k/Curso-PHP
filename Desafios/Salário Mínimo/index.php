<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salário Mínimo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <?php 
            $salario1 = $_GET['salario'] ?? 0;
        ?>
        <h1>Informe seu salário</h1>
        <form action="<?= $_SERVER['PHP_SELF']?>" method="get">
            <label for="salario">Salário(R$)</label>
            <input type="number" name="salario" id="salario">
            <p>Considerando o salário mínimo de <strong>R$1.518,00</strong></p>
            <input type="submit" value="Calcular">
        </form>
    </main>

    <section>
        <h2>Resultado Final</h2>
        <?php 
            $quantSalario = intdiv($salario1, 1518);
            $multiplicacao = $quantSalario * 1518;
            $resultado = $salario1 - $multiplicacao;

            echo "<p>Quem recebe um salário de R$ $salario1 ganha <strong>$quantSalario salários mínimos + R$ $resultado.</strong></p>"
        ?>
    </section>
</body>
</html>