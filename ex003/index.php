<!DOCTYPE html>
<html lang=pt-BR>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Váriaveis</title>
</head>
<body>
    <?php
        //Variáveis podem ser alteradas a qualquer momento durante a execução do programa. 
        $nome = "Franc";
        $sobrenome = "Kleber";

        //Constantes não podem ser alteradas, serão o mesmo valor até o final do programa.
        const PAIS = "Brasil";


        echo "Seja bem-vindo, $nome $sobrenome! Seu país é o " . PAIS;
    ?>
</body>
</html>