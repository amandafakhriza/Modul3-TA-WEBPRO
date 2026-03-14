<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: register.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
</head>
<body>

<h2>Selamat Datang <?php echo $_SESSION['username']; ?></h2>

<h3>Input Data</h3>

<form method="post">
Nama Data : <br>
<input type="text" name="data"><br><br>
<button type="submit">Tambah</button>
</form>

<h3>Data yang ditampilkan</h3>

<?php

if(isset($_POST['data'])){
    $data = $_POST['data'];
    echo "Data yang dimasukkan : ".$data;
}

?>

</body>
</html>