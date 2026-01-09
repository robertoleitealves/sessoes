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
    ?>
    <label><?php echo "Cor do carro:". $_SESSION['cor']; ?></label>
    <label><?php echo "Modelo do carro:". $_SESSION['carro']; ?></label>
</body>
</html>