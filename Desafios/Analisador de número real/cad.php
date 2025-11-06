<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analisador de número real</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <section>
            <h1>Analisador de Número Real</h1>
            <?php 
            $num = $_GET["number"] ?? 0;
            $int = (int) $num;
            $fra = $num - $int;

            echo "<p>Analisando o número <strong>" . number_format($num, 3, ",", ".") . "</strong> informado pelo usuário:</p>";
            echo "<ul><li><p>A parte inteira do número é <strong>". number_format($int, 0, "," , ".") . "</strong></p></li> <li><p> A parte fracionada do número é <strong>". number_format($fra, 3, ",", ".") ."</strong></p></li></ul>";
            ?>

            <button onclick="javascript:history.go(-1)">Voltar</button>
            
        </section>
    </header>
</body>
</html>