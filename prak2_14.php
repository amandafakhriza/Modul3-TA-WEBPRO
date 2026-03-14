<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    function Halo(int $x = 0, int $y = 0): void {
        echo $x + $y;
    }

    halo(x: 5, y: 4);
    ?>
</body>
</html>