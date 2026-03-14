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

    // Cara menambah satu nilai
    echo "Setelah diadd satu buah nilai \n";
    $nama[] = "Zaim";
    cetak(arr: $nama);

    // Cara menambah beberapa nilai sekaligus
    echo "Setelah diadd lebih dari satu buah nilai \n";
    array_push($nama, "Mega", "Caca");
    cetak(arr: $nama);

    ?>
</body>
</html>