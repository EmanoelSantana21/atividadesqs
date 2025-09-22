<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="valores.php" method="post">
    <select name="quatidade">
    <h2>escolha um número de 1 a 10</h2>
    <?php
    for ($i = 1; $i <= 10; $i++) {
        echo "<option value='$i'>$i</option>"
    }
    
    ?>
   </select>

        
    </form>
</body>
</html>