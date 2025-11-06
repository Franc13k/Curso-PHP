<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Antecessor e Sucessor</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <main>
            <h1>Resultado Final</h1>
            <?php 
                
                $number = $_GET["number"];
                $antecessor = $number -1;
                $sucessor = $number +1;
                echo "<p>O número escolhido foi <strong>$number</strong></p>";
                echo "<p>O antecessor de <strong>$number</strong> é <strong>$antecessor</strong></p>";
                echo "O sucessor de <strong>$number</strong> é <strong>$sucessor</strong>";
            ?>
            <input style="background-color: blue;" type="button" name="voltar" value="Voltar" onclick="javascript:history.go(-1)">
        </main>
    </header>
</body>
</html>