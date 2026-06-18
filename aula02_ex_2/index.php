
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
$usuario_cadastrado = "admin";
$senha_correta = "123";
$tentativa_usuario = "admin";
$tentativa_senha = "123";
$acceso_concedido = ($usuario_cadastrado === $tentativa_usuario && $senha_correta === $tentativa_senha);
var_dump ($acceso_concedido);
?>  
</body>
</html> 
 