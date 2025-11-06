<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora de Idade</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <?php 
            $anoNascimento = $_GET['anoNasc'] ?? 0;
            $anoIdade = $_GET['anoFuturo'] ?? 0;
        ?>

        <h1>Calculadora de Idade</h1>
        <form action="<?=$_SERVER['PHP_SELF']?>" method="get">
            <label for="idade">Em que ano você nasceu?</label>
            <input type="number" name="anoNasc">
            <label for="ano">Quer saber sua idade em qual ano?(Atualmente estamos em 2025)</label>
            <input type="number" name="anoFuturo">
            <input type="submit" value="Qual será minha idade?">
        </form>
    </main>

    <section>
        <h2>Resultado</h2>

        <?php 
            $idade = $anoIdade - $anoNascimento;
        echo "<p>Quem nasceu em $anoNascimento vai ter <strong>$idade anos</strong> em $anoIdade</p>";
        ?>
    </section>
</body>
</html>