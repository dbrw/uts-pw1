<?php
$sql = "SELECT * FROM tugas;";
try {
  $conn = new \PDO('sqlite:./database.db');
  $statement = $conn->query($sql);
  while (($row = $statement->fetch(PDO::FETCH_ASSOC)) !== false) {
      echo $row['deskripsi'] . ' (' . $row['waktu'] . ' menit)' . '<br>';
  }
} catch (\PDOException $e) {
  echo $e->getMessage();
}
