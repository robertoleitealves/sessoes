<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    session_start();
    $_SESSION['cor'] = "Azul";
    $_SESSION['carro'] = "UNO";
    ?>
   <a href="home.php">
    <button type="button">Voltar para Home</button>
</a>
</body>
</html>