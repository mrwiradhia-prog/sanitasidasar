<!DOCTYPE html>
<html>
<head>
    <title>Hasil Input POST</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Data yang Dikirim dengan Metode POST</h2>

    <div class="result-box">
        <?php
            // Sanitasi data input
            $nim = htmlspecialchars($_POST['nim']);
            $nama = htmlspecialchars($_POST['nama']);
            $umur = htmlspecialchars($_POST['umur']);
            $no_hp = htmlspecialchars($_POST['no_hp']);
            $tempat_lahir = htmlspecialchars($_POST['tempat_lahir']);
            $tanggal_lahir = htmlspecialchars($_POST['tanggal_lahir']);
            $alamat = htmlspecialchars($_POST['alamat']);
            $kota = htmlspecialchars($_POST['kota']);
            $jk = htmlspecialchars($_POST['jk']);
            $status = htmlspecialchars($_POST['status']);
            $email = htmlspecialchars($_POST['email']);

            echo "NIM : " . $nim . "<br>";
            echo "Nama : " . $nama . "<br>";
            echo "Umur : " . $umur . "<br>";
            echo "No HP : " . $no_hp . "<br>";
            echo "Tempat Lahir : " . $tempat_lahir . "<br>";
            echo "Tanggal Lahir : " . $tanggal_lahir . "<br>";
            echo "Alamat : " . $alamat . "<br>";

            /* ----- Menampilkan Kota menggunakan IF ----- */
            if ($kota == "Semarang") {
                echo "Kota : Semarang<br>";
            } elseif ($kota == "Solo") {
                echo "Kota : Solo<br>";
            } elseif ($kota == "Salatiga") {
                echo "Kota : Salatiga<br>";
            } elseif ($kota == "Kudus") {
                echo "Kota : Kudus<br>";
            } else {
                echo "Kota : Pekalongan<br>";
            }

            /* ----- Menampilkan Jenis Kelamin menggunakan IF ----- */
            if ($jk == "Laki-laki") {
                echo "Jenis Kelamin : Laki-laki<br>";
            } else {
                echo "Jenis Kelamin : Perempuan<br>";
            }

            /* ----- Menampilkan Status Kawin / Belum Kawin ----- */
            if ($status == "kawin") {
                echo "Status : Kawin<br>";
            } else {
                echo "Status : Belum Kawin<br>";
            }

            echo "Email : " . $email . "<br>";

            /* ----- Menampilkan Hobi ----- */
            echo "Hobi : ";
            if (!empty($_POST['hobi'])) {
                foreach ($_POST['hobi'] as $hobi) {
                    echo htmlspecialchars($hobi) . ", ";
                }
            } else {
                echo "Tidak Memiliki Hobi";
            }
        ?>
    </div>

    <div class="back-button">
        <a href="F_POST.php">Kembali ke Form</a>
    </div>
</div>

</body>
</html>