<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
$warna = "merah";

switch ($warna) {
    case "merah":
        echo "Warna adalah merah";
        break;
    case "biru":
        echo "Warna adalah biru";
        break;
    default:
        echo "Warna tidak diketahui";
    }
    ?>
</body>
</html>