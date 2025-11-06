<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Resultado</title>
</head>
<body>
    <header>
        <h1>Resultado do processamento</h1>
    </header>
    <main>
        <?php 
            $name = $_GET["nome"] ?? "nome desconhecido";
            $sobrename = $_GET["sobrenome"] ?? "sobrenome desconhecido";
            echo "<p>É um prazer te conhecer, <strong> $name $sobrename</strong></p>";
        ?>
        <p><a href="javascript:history.go(-1)">Voltar para página anterior</a></p>

    </main>
</body>
</html>