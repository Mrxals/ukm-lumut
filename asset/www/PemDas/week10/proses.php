<?php
// Komentar: Fungsi ini akan memproses string input
function analyzeString($kalimat) {
    // Requirements Teknis: Gunakan minimal 5 fungsi string yang berbeda

    // 1. Menghitung jumlah karakter (strlen)
    $panjang_karakter = strlen($kalimat);

    // 2. Mengubah ke versi huruf besar (strtoupper)
    $uppercase = strtoupper($kalimat);

    // 3. Mengubah ke versi huruf kecil (strtolower)
    $lowercase = strtolower($kalimat);

    // 4. Mengambil 5 kata pertama.
    // Pertama, pisahkan kalimat menjadi array kata-kata (explode)
    $kata_array = explode(' ', $kalimat);
    // Ambil 5 elemen pertama dari array (array_slice)
    $lima_kata_pertama_array = array_slice($kata_array, 0, 5);
    // Gabungkan kembali menjadi string (implode)
    $lima_kata_pertama = implode(' ', $lima_kata_pertama_array);
    
    // 5. Mencari posisi kata kunci "PHP" (stripos)
    // Gunakan 'stripos' agar pencarian tidak case-sensitive
    $posisi_php = stripos($kalimat, 'PHP');
    
    // Tentukan output posisi PHP
    $output_posisi_php = ($posisi_php !== false) ? $posisi_php : "Tidak ditemukan";

    // 6. Mengganti semua huruf 'a' menjadi 'o' (str_replace)
    $replace_a_to_o = str_replace(['a', 'A'], ['o', 'O'], $kalimat); // Handle 'a' kecil dan besar

    // Kumpulkan semua hasil dalam bentuk array
    $results = [
        'panjang_karakter' => $panjang_karakter,
        'uppercase' => $uppercase,
        'lowercase' => $lowercase,
        'lima_kata_pertama' => $lima_kata_pertama,
        'posisi_php' => $output_posisi_php,
        'replace_a_to_o' => $replace_a_to_o
    ];

    return $results;
}

// Cek apakah data dari form telah dikirim
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kalimat_input = $_POST['kalimat'];
    
    // Requirements Teknis: Handle case ketika input kosong
    if (empty($kalimat_input)) {
        $output_message = "<h2>Error!</h2><p>Mohon masukkan kalimat terlebih dahulu.</p><a href='index.html'>Kembali</a>";
    } else {
        // Proses analisis
        $data = analyzeString($kalimat_input);

        // Requirements Teknis: Tampilkan hasil dengan layout yang rapi

        // Komentar: Menampilkan hasil analisis dengan format yang diminta
        $output_message = "
        <div class='results-box'>
            <h2>Hasil Analisis:</h2>
            <p><strong>Input Kalimat:</strong> \"{$kalimat_input}\"</p>
            <hr>
            <p><strong>Panjang Kalimat:</strong> {$data['panjang_karakter']} karakter</p>
            <p><strong>UPPERCASE:</strong> {$data['uppercase']}</p>
            <p><strong>LOWERCASE:</strong> {$data['lowercase']}</p>
            <p><strong>5 Kata Pertama:</strong> {$data['lima_kata_pertama']}</p>
            <p><strong>Posisi 'PHP':</strong> {$data['posisi_php']}</p>
            <p><strong>Ganti 'a' dengan 'o':</strong> {$data['replace_a_to_o']}</p>
            <a href='index.html'>Ulangi</a>
        </div>
        ";
    }
} else {
    // Jika diakses langsung tanpa POST
    header("Location: index.html");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Analisis</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f4f4f4; }
        .container { max-width: 800px; margin: auto; padding: 20px; background-color: white; border: 1px solid #ccc; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .results-box { padding: 15px; border: 2px solid #007bff; border-radius: 5px; }
        hr { border: 0; border-top: 1px solid #eee; margin: 10px 0; }
        p { line-height: 1.6; }
        a { display: inline-block; margin-top: 20px; padding: 8px 15px; background-color: #6c757d; color: white; text-decoration: none; border-radius: 4px; }
        a:hover { background-color: #5a6268; }
    </style>
</head>
<body>
    <div class="container">
        <?php echo $output_message; ?>
    </div>
</body>
</html>