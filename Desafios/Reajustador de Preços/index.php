<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reajustador de preços</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <?php 
            $preco = $_REQUEST['preco'] ?? 0;
            $reajuste = $_REQUEST['reajuste'] ?? 0;
        ?>
        <h1>Reajustador de Preços</h1>
        <form action="<?=$_SERVER['PHP_SELF']?>" method="get">
            <label for="preco">Preço do Produto(R$)</label>
            <input type="number" name="preco" id="preco" value="<?= $preco?>">
            <label for="reajuste">Qual será o percentual de reajuste? (<strong><span id="p">?</span>%</strong>)</label>
            <input type="range" name="reajuste" id="reajuste" min="0" max="100" step="1" oninput="mudaValor()" value="<?= $reajuste?>">

            <input type="submit" value="Reajustar" id="reajustar">
        </form>
    </main>
    <?php 
        $aumento = $preco * $reajuste / 100;
        $novo = $preco + $aumento;
    ?>
    <section>
        <h2>Resultado do Reajuste</h2>
        <p>O produto que custava R$<?=number_format($preco, 2, ",", ".")?>, com <strong><?=$reajuste?>% de aumento</strong> vai passar a custar <strong>R$<?=number_format($novo, 2, ",", ".")?></strong> a paritr de agora.</p>
    </section>
    <script>
        mudaValor()
        function mudaValor() {
            p.innerText = reajuste.value;
        }
    </script>
</body>
</html>