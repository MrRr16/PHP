
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
define("NOME_LOJA", "Minhaloja");
$produto="Camisa"; 
$preco=50;   
$quantidade= 2;
$valor_total= $preco * $quantidade;
echo "Loja: " . NOME_LOJA . " Produto: $produto  " . "Quantidade: $quantidade  " . "Total: $valor_total"
?>  
</body>
</html> 
 