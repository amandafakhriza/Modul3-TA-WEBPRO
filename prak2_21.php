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

    // Menghapus elemen menggunakan array_splice
    echo "Setelah menghapus elemen pertama menggunakan array_splice \n";
    array_splice($nama, 0, 2); // Menghapus "Andi" dan "Budi"
    cetak(arr: $nama);

    ?>
</body>
</html>