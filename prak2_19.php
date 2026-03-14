<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    function cetak($arr): void {

        for ($x = 0; $x < count($arr); $x++) {
            echo "Nama: $arr[$x] \n";
        }
    }

    $nama = array("Andi", "Budi", "Cecep");
    cetak(arr: $nama);

    // Cara mengupdate dengan index
    echo "Setelah diupdate \n";
    $nama[2] = "Zaim";
    cetak(arr: $nama);

    ?>
</body>
</html>