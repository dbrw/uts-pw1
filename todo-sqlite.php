<?php
session_start();
try {
  $conn = new \PDO('sqlite:./database.db');
} catch (\PDOException $e) {
  die($e->getMessage());
}

if($_SERVER['REQUEST_METHOD'] === 'POST') {
  $method = isset($_REQUEST['method']) ? $_REQUEST['method'] : false;
  switch ($method) {
    case 'tambah':
      $tugasBaru = $_POST['tugas'];
      $statement = $conn->prepare("INSERT INTO tugas (deskripsi, waktu) VALUES (?, 0);");
      $statement->execute([$tugasBaru]);
      header('Location: ' . $_SERVER['SCRIPT_NAME']);
      break;
    case 'hapus':
      $untukDihapus = $_POST['id'];
      $statement = $conn->prepare("DELETE FROM tugas WHERE id=?;");
      $statement->execute([$untukDihapus]);
      header('Location: ' . $_SERVER['SCRIPT_NAME']);
      break;
    case 'update':
      $untukDiupdate = $_POST['id'];
      $statement = $conn->prepare("UPDATE tugas set deskripsi = ? WHERE id = ?;");
      $statement->execute([$_POST['tugas'], $untukDiupdate]);
      $tugasDiedit = $statement->fetch(PDO::FETCH_ASSOC);
      header('Location: ' . $_SERVER['SCRIPT_NAME']);
      break;
  }
}

if($_SERVER['REQUEST_METHOD'] === 'GET') {
  $method = isset($_GET['method']) ? $_GET['method'] : false;
  switch ($method) {
    case 'hapus-semua':
      session_destroy();
      header('Location: ' . $_SERVER['SCRIPT_NAME']);
      break;
    case 'edit':
      if (isset($_GET['id'])) {
        $statement = $conn->prepare("SELECT * FROM tugas WHERE id = ?;");
        $statement->execute([$_GET['id']]);
        $tugasDiedit = $statement->fetch(PDO::FETCH_ASSOC);
      } else {
        header('Location: ' . $_SERVER['SCRIPT_NAME']);
      }
      echo renderFormEdit($_GET['id'], $tugasDiedit);
      break;
    default:
      $statement = $conn->query("SELECT * FROM tugas;");
      $tugas = $statement->fetchAll(PDO::FETCH_ASSOC);
      echo renderListingTugas($tugas);
      break;
  }
}

function renderListingTugas($daftarTugas) {
  if($daftarTugas) {
    $tugasTugas = "<ol>";
    foreach($daftarTugas as $idx => $tugas) {
      $tugasTugas .= <<<HTML
      <li>
        {$tugas['deskripsi']} ({$tugas['waktu']} menit)
        <a href="{$_SERVER['SCRIPT_NAME']}?method=edit&id={$tugas['id']}">EDIT</a>
        <form style="display:inline-block" method="post" action="{$_SERVER['SCRIPT_NAME']}?method=hapus">
          <input type="hidden" name="id" value="{$tugas['id']}" />
          <button type="submit">🗑️ </button>
        </form>
      </li>
      HTML;
    }
    $tugasTugas .= "</ol>";
  } else {
    $tugasTugas = 'Belum ada tugas';
  }
  return <<<HTML
<h1>Apa lagi?</h1>
<form name="apalagi" method="post" action="{$_SERVER['SCRIPT_NAME']}?method=tambah">
  <input name="tugas" type="text" placeholder="tulis tugas" />
  <button type="submit">Simpan</button>
</form>
<h2>Daftar tugas</h2>
{$tugasTugas}
<hr />
<a href="?method=hapus-semua">HAPUS SEMUA ☢️ </a>
HTML;
}

function renderFormEdit($id, $tugas) {
  return <<<HTML
<h1>EDIT</h1>
<form name="update" method="post" action="{$_SERVER['SCRIPT_NAME']}?method=update">
  <input type="hidden" name="id" value="{$tugas['id']}" />
  <input name="tugas" value="{$tugas['deskripsi']}" type="text" placeholder="tulis tugas" />
  <button type="submit">Simpan</button>
</form>
HTML;
}
