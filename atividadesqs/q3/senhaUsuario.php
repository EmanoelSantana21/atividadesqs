<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <body>
        <?php
        $usuario = "SalGruosso";
        $senha = 12345;
        $usuarioSanha = htmlspecialchars($_POST['usuario']);
        $senhaUsuario = htmlspecialchars($_POST['senha']);
        if ($usuario == $usuarioSanha && $senha == $senhaUsuario){
            echo("Bem Vindo MESTRE SUPREMO!!!");
        } else {
            echo ("ATIVAR ALTO DESTRUIÇÃO EMINENTE!!!!!");
        };
        
        ?>
    </body>
</body>
</html>