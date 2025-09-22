<!DOCTYPE html>
<html>
<head>
    <title>Resultado</title>
</head>
<body>

    <h2>Resultado do Cálculo</h2>

    <?php
    $largura = $_POST['largura'];
    $altura = $_POST['altura'];

    $area = $largura * $altura;
    $perimetro = 2 * ($largura + $altura);
    
    echo "A área do retângulo é: " . $area;
    echo "<br>";
    echo "O perímetro do retângulo é: " . $perimetro;
    ?>

</body>
</html>