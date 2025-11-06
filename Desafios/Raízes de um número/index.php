<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Raízes de um número</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <h1>Raízes de um número</h1>
        <?php 
            $num = $_GET['number'];
        ?>
        <form action="<?=$_SERVER['PHP_SELF'] ?>" method="get">
            <label for="numero">Informe um número</label>
            <input type="number" name="number" id="number">
            <input type="submit" name="submit" value="Calcular Raízes">
        </form>

    </main>

    <section>

            <h2>Resultado Final</h2>
            <?php 
                $raizquad = sqrt($num);
                $raizcub = pow($num, 1/3);

                echo "<p>Analisando o <strong>número $num</strong>, temos:</p>";
                echo "<ul><li>A sua raiz quadrada é <strong>" . number_format($raizquad, 3, ",", ".")."</strong></li>
                <li>A sua raiz cúbica é <strong>". number_format($raizcub, 3, ",", ".") ."</strong></li></ul> ";
            ?>
            
        </section>
</body>
</html>