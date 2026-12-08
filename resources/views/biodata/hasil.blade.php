
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Biodata Mahasiswa</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            background: white;
            width: 90%;
            max-width: 450px;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        h2 {
            text-align: center;
            color: #1e293b;
            margin-top: 0;
        }

        .data {
            background: #f8fafc;
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
            color: #334155;
        }

        .data strong {
            display: block;
            margin-bottom: 8px;
            color: #64748b;
        }

        a {
            display: block;
            text-align: center;
            margin-top: 25px;
            padding: 12px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }

        a:hover {
            background: #1d4ed8;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Data Biodata Mahasiswa</h2>

        <div class="data">
            <strong>Nama Lengkap</strong>
            {{ session('nama') }}
        </div>

        <div class="data">
            <strong>Nomor Induk Mahasiswa</strong>
            {{ session('nim') }}
        </div>

        <a href="{{ route('biodata.form') }}">Kembali ke Form</a>
    </div>

</body>
</html>
