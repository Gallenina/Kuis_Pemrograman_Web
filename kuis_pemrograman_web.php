<html>
<head>
    <title>Aplikasi Biodata Mahasiswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #121212; /* warna hitam */
            color: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            flex-direction: column;
        }
        h2, h3 {
            color: #00adb5;
            text-align: center;
        }
        .container {
            width: 420px;
            margin: 15px auto;
        }
        form {
            margin-bottom: 20px;
            padding: 15px;
            border-radius: 10px;
            background: #1e1e1e;
            box-shadow: 0 2px 6px rgba(0,0,0,0.6);
        }
        label {
            font-weight: bold;
            display: block;
            margin-top: 8px;
        }
        input, select, textarea, button {
            width: 100%;
            padding: 8px;
            margin: 6px 0;
            border: 1px solid #444;
            border-radius: 6px;
            background: #2c2c2c;
            color: #f5f5f5;
        }
        input[type="radio"], input[type="checkbox"] {
            width: auto;
            margin-right: 5px;
        }
        button {
            background: #00adb5;
            color: #fff;
            border: none;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            background: #007a80;
        }
        table {
            border-collapse: collapse;
            margin-top: 20px;
            width: 100%;
            background: #1e1e1e;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 6px rgba(0,0,0,0.6);
        }
        th, td {
            border: 1px solid #333;
            padding: 10px;
        }
        th {
            background-color: #00adb5;
            color: white;
            text-align: left;
            width: 150px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Formulir Biodata Mahasiswa</h2>
        <form method="POST" action="">
            <label>Nama Lengkap:</label>
            <input type="text" name="nama" required>

            <label>NIM:</label>
            <input type="text" name="nim" required>

            <label>Program Studi:</label>
            <select name="program_studi" required>
                <option value="Informatika">Informatika</option>
                <option value="Sistem Informasi">Sistem Informasi</option>
                <option value="Teknik Elektro">Teknik Elektro</option>
                <option value="Teknik Sipil">Teknik Sipil</option>
                <option value="Teknik Metalurgi">Teknik Metalurgi</option>
                <option value="Teknik Kimia">Teknik Kimia</option>
                <option value="Teknik Industri">Teknik Industri</option>
                <option value="Arsitektur">Arsitektur</option>
                <option value="Desain Produk">Desain Produk</option>
                <option value="Teknik Lingkungan">Teknik Lingkungan</option>
                <option value="Teknik Geofisika">Teknik Geofisika</option>
                <option value="Teknik Geologi">Teknik Geologi</option>
                <option value="Teknik Pertambangan">Teknik Pertambangan</option>
                <option value="Teknik Perkapalan">Teknik Perkapalan</option>
                <option value="Teknik Pangan">Teknik Pangan</option>
                <option value="Teknologi Informasi">Teknologi Informasi</option>
                <option value="Matematika">Matematika</option>
                <option value="Fisika">Fisika</option>
                <option value="Kimia">Kimia</option>
                <option value="Biologi">Biologi</option>
                <option value="Statistika">Statistika</option>
                <option value="Farmasi">Farmasi</option>
                <option value="Kedokteran">Kedokteran</option>
            </select>

            <label>Jenis Kelamin:</label>
            <input type="radio" name="jenis_kelamin" value="Laki-laki" required> Laki-laki
            <input type="radio" name="jenis_kelamin" value="Perempuan"> Perempuan<br>

            <label>Hobi:</label>
            <input type="checkbox" name="hobi[]" value="Membaca"> Membaca<br>
            <input type="checkbox" name="hobi[]" value="Olahraga"> Olahraga<br>
            <input type="checkbox" name="hobi[]" value="Musik"> Musik<br>
            <input type="checkbox" name="hobi[]" value="Traveling"> Traveling<br>
            <input type="checkbox" name="hobi[]" value="Main Game"> Main Game<br>
            <input type="checkbox" name="hobi[]" value="Bernyanyi"> Bernyanyi<br>
            <input type="checkbox" name="hobi[]" value="Memasak"> Memasak<br>
            <input type="checkbox" name="hobi[]" value="Berkebun"> Berkebun<br>
            <input type="checkbox" name="hobi[]" value="Fotografi"> Fotografi<br>
            <input type="checkbox" name="hobi[]" value="Memancing"> Memancing<br>
            <input type="checkbox" name="hobi[]" value="Menonton Film"> Menonton Film<br>

            <label>Alamat:</label>
            <textarea name="alamat" rows="3"></textarea>

            <button type="submit" name="kirim_biodata">Kirim</button>
        </form>

        <?php
        if (isset($_POST['kirim_biodata'])) {
            $nama = $_POST['nama'];
            $nim = $_POST['nim'];
            $program_studi = $_POST['program_studi'];
            $jenis_kelamin = $_POST['jenis_kelamin'];
            $hobi = isset($_POST['hobi']) ? implode(", ", $_POST['hobi']) : "-";
            $alamat = $_POST['alamat'];

            echo "<h3>Data Biodata Mahasiswa</h3>";
            echo "<table>
                    <tr><th>Nama Lengkap</th><td>$nama</td></tr>
                    <tr><th>NIM</th><td>$nim</td></tr>
                    <tr><th>Program Studi</th><td>$program_studi</td></tr>
                    <tr><th>Jenis Kelamin</th><td>$jenis_kelamin</td></tr>
                    <tr><th>Hobi</th><td>$hobi</td></tr>
                    <tr><th>Alamat</th><td>$alamat</td></tr>
                  </table>";
        }
        ?>

        <h2>Formulir Pencarian</h2>
        <form method="GET" action="">
            <label>Kata Kunci:</label>
            <input type="text" name="kata_kunci" required>
            <button type="submit">Cari</button>
        </form>

        <?php
        if (isset($_GET['kata_kunci'])) {
            $kata_kunci = htmlspecialchars($_GET['kata_kunci']);
            echo "<p>Anda mencari data dengan kata kunci: <b style='color:#00adb5;'>$kata_kunci</b></p>";
        }
        ?>
    </div>
</body>
</html>