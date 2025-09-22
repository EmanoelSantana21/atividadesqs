<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="esportes.php" method="post">
        <input type="checkbox" id="opcao1" name="interesses[]" value="volei">
        <label for="opcao1">VÔLEI</label><br>

        <input type="checkbox" id="opcao2" name="interesses[]" value="basquete">
        <label for="opcao2">BASQUETE</label><br>

        <input type="checkbox" id="opcao3" name="interesses[]" value="tenis">
        <label for="opcao3">TÊNIS</label><br>

        <input type="checkbox" id="opcao4" name="interesses[]" value="capoeira">
        <label for="opcao4">CAPOEIRA</label><br>

        <input type="checkbox" id="opcao5" name="interesses[]" value="futebool">
        <label for="opcao5">FUTEBOOL</label><br>

        <button>Enviar</button>

    </form>
</body>
</html>