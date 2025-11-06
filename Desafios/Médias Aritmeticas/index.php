<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Médias Aritmeticas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <?php 
            $valor1 = $_GET['v1'] ?? 0;
            $peso1 = $_GET['p1'] ?? 0;
            $valor2 = $_GET['v2'] ?? 0;
            $peso2 = $_GET['p2'] ?? 0;
        ?>
        <h1>Médias Aritméticas</h1>
        <form action="<?=$_SERVER['PHP_SELF']?>" method="get">
            <label for="valor1">1º Valor</label>
            <input type="number" name="v1">
            <label for="peso1">1º Peso</label>
            <input type="number" name="p1">
            <label for="valor2">2º Valor</label>
            <input type="number" name="v2">
            <label for="peso2">2º Peso</label>
            <input type="number" name="p2">
            <input type="submit" value="Calcular Médias">
        </form>
    </main>

    <section>
            <h2>Calculo das Médias</h2>
            <?php 
                $mediaSimples = ($valor1 + $valor2) / 2;

                $somaPonderada = ($valor1 * $peso1) + ($valor2 * $peso2);
                $somaPesos = $peso1 + $peso2;
                $mediaPonderada = $somaPonderada / $somaPesos;

                echo "<p>Analisando os valores <strong>$valor1 e $valor2</strong></p>";
                echo "<p><ul><li>A <strong>Média Aritmética Simples</strong> entre o valores é igual a ". number_format($mediaSimples, 2, ",", ".") ."</li><li>A <strong>Média Aritmética Ponderada</strong> com pesos $peso1 e $peso2 é igual a ". number_format($mediaPonderada, 2, ",", ".") ."</li></ul></p>";
            ?>
        </section>
</body>
</html>