<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Data Diri</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #00bcd4, #4caf50);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        form {
            background-color: white;
            padding: 30px 40px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            width: 400px;
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
        }
        label {
            font-weight: bold;
            color: #333;
        }
        input, select, textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0 16px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-sizing: border-box;
            transition: 0.3s;
        }
        input:focus, select:focus, textarea:focus {
            border-color: #00bcd4;
            box-shadow: 0 0 5px rgba(0,188,212,0.5);
        }
        input[type="submit"] {
            background-color: #00bcd4;
            color: white;
            border: none;
            font-weight: bold;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #0097a7;
        }
    </style>
</head>
<body>

<form action="post.php" method="POST">
    <h2>Formulir Data Diri</h2>

    <label>Nama Lengkap:</label>
    <input type="text" name="nama" placeholder="Masukkan nama lengkap" required>

    <label>NIM:</label>
    <input type="text" name="nim" placeholder="Masukkan NIM Anda" required>

    <label>Alamat:</label>
    <textarea name="alamat" rows="3" placeholder="Masukkan alamat lengkap" required></textarea>

    <label>Tanggal Lahir:</label>
    <input type="date" name="tanggal_lahir" required>

    <label>Jenis Kelamin:</label>
    <select name="jenis_kelamin" required>
        <option value="">-- Pilih Jenis Kelamin --</option>
        <option value="Laki-laki">Laki-laki</option>
        <option value="Perempuan">Perempuan</option>
    </select>

    <label>Email:</label>
    <input type="email" name="email" placeholder="contoh@email.com" required>

    <label>No. Telepon:</label>
    <input type="tel" name="telepon" placeholder="08xxxxxxxxxx" required>

    <label>Hobi:</label>
    <input type="text" name="hobi" placeholder="Contoh: Membaca, Musik, Olahraga">

    <input type="submit" value="Kirim Data">
</form>

</body>
</html><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Data Diri</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #00bcd4, #4caf50);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        form {
            background-color: white;
            padding: 30px 40px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            width: 400px;
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
        }
        label {
            font-weight: bold;
            color: #333;
        }
        input, select, textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0 16px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-sizing: border-box;
            transition: 0.3s;
        }
        input:focus, select:focus, textarea:focus {
            border-color: #00bcd4;
            box-shadow: 0 0 5px rgba(0,188,212,0.5);
        }
        input[type="submit"] {
            background-color: #00bcd4;
            color: white;
            border: none;
            font-weight: bold;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #0097a7;
        }
    </style>
</head>
<body>

<form action="post.php" method="POST">
    <h2>Formulir Data Diri</h2>

    <label>Nama Lengkap:</label>
    <input type="text" name="nama" placeholder="Masukkan nama lengkap" required>

    <label>NIM:</label>
    <input type="text" name="nim" placeholder="Masukkan NIM Anda" required>

    <label>Alamat:</label>
    <textarea name="alamat" rows="3" placeholder="Masukkan alamat lengkap" required></textarea>

    <label>Tanggal Lahir:</label>
    <input type="date" name="tanggal_lahir" required>

    <label>Jenis Kelamin:</label>
    <select name="jenis_kelamin" required>
        <option value="">-- Pilih Jenis Kelamin --</option>
        <option value="Laki-laki">Laki-laki</option>
        <option value="Perempuan">Perempuan</option>
    </select>

    <label>Email:</label>
    <input type="email" name="email" placeholder="contoh@email.com" required>

    <label>No. Telepon:</label>
    <input type="tel" name="telepon" placeholder="08xxxxxxxxxx" required>

    <label>Hobi:</label>
    <input type="text" name="hobi" placeholder="Contoh: Membaca, Musik, Olahraga">

    <input type="submit" value="Kirim Data">
</form>

</body>
</html>