<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=], initial-scale=1.0">
    <title>Document</title>
</head>
<body>
        <?php
    function Halo($nama = "World"): void {
        echo "Hello, $nama!\n";
    }

    Halo();
    Halo(nama: "Dia");
    ?>
</body>
</html>