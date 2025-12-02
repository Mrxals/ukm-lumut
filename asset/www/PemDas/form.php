<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = htmlspecialchars($_POST['nama']);
    $email = htmlspecialchars($_POST['email']);
    $telepon = htmlspecialchars($_POST['telepon']);
    $prodi = htmlspecialchars($_POST['prodi']);
    $pesan = htmlspecialchars($_POST['pesan']);

    // Validasi input
    if (empty($nama) || empty($email) || empty($telepon) || empty($prodi)) {
        echo "<h3 style='color:red; text-align:center;'>Semua field wajib diisi!</h3>";
        echo "<p style='text-align:center;'><a href='index.html'>Kembali ke Form</a></p>";
    } else {
        echo "<div style='font-family:Arial; background:#e6f2ff; padding:20px; border-radius:10px; width:400px; margin:50px auto;'>";
        echo "<h2 style='text-align:center; color:#2b4d8a;'>Data Pendaftaran</h2>";
        echo "<p><strong>Nama Lengkap:</strong> $nama</p>";
        echo "<p><strong>Email:</strong> $email</p>";
        echo "<p><strong>No. Telepon:</strong> $telepon</p>";
        echo "<p><strong>Program Studi:</strong> $prodi</p>";
        echo "<p><strong>Pesan:</strong> $pesan</p>";
        echo "<hr>";
        echo "<p style='text-align:center; color:green; font-weight:bold;'>Data berhasil dikirim!</p>";
        echo "<div style='text-align:center;'><a href='index.html' style='color:#2b4d8a;'>Kembali ke Form</a></div>";
        echo "</div>";
    }
} else {
    echo "<h3 style='text-align:center; color:red;'>Akses langsung tidak diperbolehkan!</h3>";
}
