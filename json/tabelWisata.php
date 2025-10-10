<?php
$koneksi = mysqli_connect("localhost", "root", "", "json");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$query = "SELECT * FROM wisata";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Wisata</title>
  <style>
    table {
      border-collapse: collapse;
      width: 50%;
      margin: 20px auto;
      font-family: Arial, sans-serif;
    }
    th, td {
      border: 1px solid black;
      padding: 8px;
      text-align: left;
    }
    th {
      font-weight: bold;
    }
  </style>
</head>
<body>
  <table>
    <tr>
      <th>KOTA</th>
      <th>LANDMARK</th>
      <th>TARIF</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
      <td><?php echo $row['kota']; ?></td>
      <td><?php echo $row['landmark']; ?></td>
      <td><?php echo $row['tarif']; ?></td>
    </tr>
    <?php } ?>

  </table>
</body>
</html>

<?php mysqli_close($koneksi); ?>
