<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Data Siswa</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{
            background:#f2f2f2;
            padding:30px;
        }

        .container{
            width:90%;
            margin:auto;
            background:white;
            padding:20px;
            border-radius:8px;
            box-shadow:0 0 10px rgba(0,0,0,.2);
        }

        h2{
            margin-bottom:20px;
            text-align:center;
        }

        .btn{
            background:#0d6efd;
            color:white;
            padding:10px 15px;
            text-decoration:none;
            border-radius:5px;
        }

        table{
            width:100%;
            margin-top:20px;
            border-collapse:collapse;
        }

        table th,
        table td{
            border:1px solid #ddd;
            padding:12px;
            text-align:center;
        }

        table th{
            background:#0d6efd;
            color:white;
        }

        tr:nth-child(even){
            background:#f9f9f9;
        }

        .edit{
            background:orange;
            color:white;
            padding:6px 12px;
            text-decoration:none;
            border-radius:4px;
        }

        .hapus{
            background:red;
            color:white;
            border:none;
            padding:6px 12px;
            cursor:pointer;
            border-radius:4px;
        }
    </style>

</head>
<body>

<div class="container">

    <h2>CRUD DATA SISWA</h2>

    <a href="/tambah" class="btn">+ Tambah Data</a>

    <table>

        <tr>
            <th>No</th>
            <th>NIS</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Jurusan</th>
            <th>Aksi</th>
        </tr>

        @php
            $no = 1;
        @endphp

        @foreach($siswas as $siswa)

        <tr>

            <td>{{ $no++ }}</td>

            <td>{{ $siswa->nis }}</td>

            <td>{{ $siswa->nama }}</td>

            <td>{{ $siswa->kelas }}</td>

            <td>{{ $siswa->jurusan }}</td>

            <td>

                <a href="/edit/{{ $siswa->id }}" class="edit">
                    Edit
                </a>

                <form action="/hapus/{{ $siswa->id }}" method="POST" style="display:inline;">

                    @csrf
                    @method('DELETE')

                    <button class="hapus">
                        Hapus
                    </button>

                </form>

            </td>

        </tr>

        @endforeach

    </table>

</div>

</body>
</html>