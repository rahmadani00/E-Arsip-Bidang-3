<?php
require 'koneksi.php';

$q = isset($_GET['q']) ? trim($_GET['q']) : "";

if ($q === "") {
    $sql = "SELECT * FROM dokumen ORDER BY id DESC";
    $stmt = $koneksi->prepare($sql);
} else {
    $like = "%$q%";
    $sql = "SELECT * FROM dokumen
            WHERE nama_dokumen LIKE ?
               OR waktu LIKE ?
               OR lokasi LIKE ?
               OR satwa LIKE ?
            ORDER BY id DESC";
    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param("ssss", $like, $like, $like, $like);
}

$stmt->execute();
$res = $stmt->get_result();

while ($row = $res->fetch_assoc()) {

    $file = $row['file'];
    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));

    if (in_array($ext,['jpg','jpeg','png','gif'])) {
        $preview = "<img src='uploads/$file' style='width:80px;border-radius:5px;'>";
    }
    elseif ($ext === "pdf") {
        $preview = "<img src='https://cdn-icons-png.flaticon.com/512/337/337946.png' style='width:60px;'>";
    }
    else {
        $preview = "Download";
    }

    echo "
    <tr>
        <td>{$row['id']}</td>
        <td>{$row['nama_dokumen']}</td>
        <td>{$row['waktu']}</td>
        <td>{$row['lokasi']}</td>
        <td>{$row['satwa']}</td>
        <td><a href='uploads/$file' target='_blank'>$preview</a></td>
        <td class='text-center'>
          <a href='edit.php?id={$row['id']}' class='btn btn-warning btn-sm'><i class='fa fa-edit'></i></a>
          <a href='delete.php?id={$row['id']}' class='btn btn-danger btn-sm' onclick=\"return confirm('Yakin hapus?')\"><i class='fa fa-trash'></i></a>
        </td>
    </tr>";
}
