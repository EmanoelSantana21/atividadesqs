<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    
    $opcao = $_POST['interesses'];
    
    $tamanhoArray = count($opcao);
    echo($tamanhoArray);
    for ($i = 0; $i < $tamanhoArray; $i++){
        echo("<p>".$opcao[$i]."</p>");
    };
//for (i = 0; i > 5; i++)
    //opcao = [1, 2, 3]
    //console.log(opcao[1])



    





    
    ?>
    
</body>
</html>