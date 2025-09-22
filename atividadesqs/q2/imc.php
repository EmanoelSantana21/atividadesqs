<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        img{
            width: 90vw;
            height: 90vh;
        
        }
    </style>
</head>
<body>
    <?php
        $peso = htmlspecialchars($_POST["peso"]);
        $altura = htmlspecialchars($_POST["altura"]);
        $imc = number_format($peso / ($altura * $altura),2);
        echo ("Seu peso é " . $imc);
        if ($imc > 25) {
            echo ("<p>Você é a thais carlar</p>" . "<img src="."https://revistaanamaria.com.br/wp-content/uploads/2025/05/thais-carla-bariatrica.jpg>" );
        } 
        elseif ($imc == 25) {
            echo ("<p>Você está no shapeee</p>" . "<img src="."https://www.famousbirthdays.com/faces/stronda-leo-image.jpg>");
        }        
        else {
            echo ("<p>Você é um esqueletooooo</p>" . "<img src=". "https://i.ytimg.com/vi/UA4gTPg5EUM/maxresdefault.jpg>");
        } 
    ?>
</body>
</html>