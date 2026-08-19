<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Siswa</title>

    <style>
        body{
            font-family:Arial;
            background:#f2f2f2;
        }

        .container{
            width:500px;
            margin:40px auto;
            background:white;
            padding:20px;
            border-radius:8px;
            box-shadow:0 0 10px rgba(0,0,0,.2);
        }

        h2{
            text-align:center;
        }

        input{
            width:100%;
            padding:10px;
            margin:10px 0;
        }

        button{
            background:#0d6efd;
            color:white;
            padding:10px 15px;
            border:none;
            cursor:pointer;
        }

        a{
            text-decoration:none;
            margin-left:10px;
        }
    </style>

</head>
<body>

<div class="container">

<h2>Tambah Data Siswa</h2>

<form action="/simpan" method="POST">

    @csrf

    <input type="text" name="nis" placeholder="NIS" required>

    <input type="text" name="nama" placeholder="Nama" required>

    <input type="text" name="kelas" placeholder="Kelas" required>

    <input type="text" name="jurusan" placeholder="Jurusan" required>

    <button type="submit">
        Simpan
    </button>

    <a href="/">Kembali</a>

</form>

</div>

</body>
</html>