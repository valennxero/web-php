<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Project Webpro</title>
</head>

<body>
  <p><a href='tambah.php'>[Tambah Transaksi]</a>&nbsp;&nbsp;&nbsp;&nbsp;<a href='setting.php'>[Setting]</a></p>
  <hr>
  <?php
  session_start();

  $listTransaksi = [];

  if (!isset($_SESSION['listTransaksi'])) {
    $_SESSION['listTransaksi'] = [];
  }

  if (isset($_POST['txtTanggal']) && isset($_POST['txtNominal'])) {
    $_SESSION['listTransaksi'][] = [
      "tanggal" => $_POST['txtTanggal'],
      "nominal" => $_POST['txtNominal']
    ];
  }

  $listTransaksi = $_SESSION['listTransaksi'];

  if (empty($listTransaksi)) {
    echo "<p><i>Belum ada data</i></p>";
  } else {
    echo '<ul>';
    foreach ($listTransaksi as $data) {
      echo"<li>{$data['tanggal']} - {$data['nominal']}</li>";
    }
    echo '</ul>';
  }
  ?>

</html>