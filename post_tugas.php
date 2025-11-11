<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Formulir Data Diri</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #27702aff, #00bcd4);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .card {
            background-color: white;
            width: 450px;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
        }
        p {
            font-size: 16px;
            margin: 8px 0;
            color: #333;
        }
        span {
            font-weight: bold;
            color: #00bcd4;
        }
        a {
            display: block;
            margin-top: 25px;
            text-align: center;
            background-color: #00bcd4;
            color: white;
            text-decoration: none;
            padding: 10px;
            border-radius: 8px;
            transition: 0.3s;
        }
        a:hover {
            background-color: #0097a7;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Data Diri Anda</h2>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nama = htmlspecialchars($_POST['nama']);
        $nim = htmlspecialchars($_POST['nim']);
        $alamat = htmlspecialchars($_POST['alamat']);
        $tanggal_lahir = htmlspecialchars($_POST['tanggal_lahir']);
        $jenis_kelamin = htmlspecialchars($_POST['jenis_kelamin']);
        $email = htmlspecialchars($_POST['email']);
        $telepon = htmlspecialchars($_POST['telepon']);
        $hobi = htmlspecialchars($_POST['hobi']);

        echo "<p><span>Nama Lengkap:</span> $nama</p>";
        echo "<p><span>NIM:</span> $nim</p>";
        echo "<p><span>Alamat:</span> $alamat</p>";
        echo "<p><span>Tanggal Lahir:</span> $tanggal_lahir</p>";
        echo "<p><span>Jenis Kelamin:</span> $jenis_kelamin</p>";
        echo "<p><span>Email:</span> $email</p>";
        echo "<p><span>No. Telepon:</span> $telepon</p>";
        echo "<p><span>Hobi:</span> $hobi</p>";
    } else {
        echo "<p>Silakan isi formulir terlebih dahulu.</p>";
    }
    ?>

    <a href="tugaspost.php">Kembali ke Formulir</a>
</div>

</body>
</html>