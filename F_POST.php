<!DOCTYPE html>
<html>
<head>
    <title>Form Input Data Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
    <script>
        function validateNIM() {
            var nim = document.getElementById('nim').value;
            if (nim.length > 14) {
                alert('NIM tidak boleh lebih dari 14 karakter!');
                document.getElementById('nim').value = nim.substring(0, 14);
                return false;
            }
            if (!/^[0-9.]+$/.test(nim)) {
                alert('NIM hanya boleh berisi angka dan titik!');
                return false;
            }
            return true;
        }

        function validateNama() {
            var nama = document.getElementById('nama').value;
            if (!/^[a-zA-Z\s]+$/.test(nama)) {
                alert('Nama hanya bisa diisi huruf dan tidak kosong!');
                return false;
            }
            return true;
        }

        function validateUmur() {
            var umur = document.getElementById('umur').value;
            if (!/^[0-9]+$/.test(umur)) {
                alert('Umur hanya bisa diisi angka dan tidak kosong!');
                return false;
            }
            return true;
        }
    </script>
</head>
<body>

<div class="container">
    <h2>Form Input Data Mahasiswa</h2>
    
    <form action="proses_post_sanitasi.php" method="POST">
        <div class="form-group">
            <label for="nim">NIM:</label>
            <input type="text" id="nim" name="nim" onblur="validateNIM()" required>
            <small>Maksimal 14 karakter, hanya angka dan titik</small>
        </div>

        <div class="form-group">
            <label for="nama">Nama:</label>
            <input type="text" id="nama" name="nama" onblur="validateNama()" required>
            <small>Hanya huruf, tidak boleh kosong</small>
        </div>

        <div class="form-group">
            <label for="umur">Umur:</label>
            <input type="text" id="umur" name="umur" onblur="validateUmur()" required>
            <small>Hanya angka, tidak boleh kosong</small>
        </div>

        <div class="form-group">
            <label for="no_hp">No HP:</label>
            <input type="text" id="no_hp" name="no_hp" required>
        </div>

        <div class="form-group">
            <label for="tempat_lahir">Tempat Lahir:</label>
            <input type="text" id="tempat_lahir" name="tempat_lahir" required>
        </div>

        <div class="form-group">
            <label for="tanggal_lahir">Tanggal Lahir:</label>
            <input type="date" id="tanggal_lahir" name="tanggal_lahir" required>
        </div>

        <div class="form-group">
            <label for="alamat">Alamat:</label>
            <textarea id="alamat" name="alamat" rows="3" required></textarea>
        </div>

        <div class="form-group">
            <label for="kota">Kota:</label>
            <select id="kota" name="kota" required>
                <option value="">Pilih Kota</option>
                <option value="Semarang">Semarang</option>
                <option value="Solo">Solo</option>
                <option value="Salatiga">Salatiga</option>
                <option value="Kudus">Kudus</option>
                <option value="Pekalongan">Pekalongan</option>
            </select>
        </div>

        <div class="form-group">
            <label>Jenis Kelamin:</label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="jk" value="Laki-laki" required>
                    Laki-laki
                </label>
                <label class="radio-label">
                    <input type="radio" name="jk" value="Perempuan" required>
                    Perempuan
                </label>
            </div>
        </div>

        <div class="form-group">
            <label>Status:</label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="status" value="kawin" required>
                    Kawin
                </label>
                <label class="radio-label">
                    <input type="radio" name="status" value="belum_kawin" required>
                    Belum Kawin
                </label>
            </div>
        </div>

        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
        </div>

        <div class="form-group">
            <label>Hobi:</label>
            <div class="checkbox-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="hobi[]" value="Membaca">
                    Membaca
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="hobi[]" value="Olahraga">
                    Olahraga
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="hobi[]" value="Musik">
                    Musik
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="hobi[]" value="Travelling">
                    Travelling
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="hobi[]" value="Gaming">
                    Gaming
                </label>
            </div>
        </div>

        <div class="form-group">
            <button type="submit" class="btn-submit">Kirim Data</button>
            <button type="reset" class="btn-reset">Reset Form</button>
        </div>
    </form>
</div>

</body>
</html>