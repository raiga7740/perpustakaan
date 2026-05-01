<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Perpustakaan</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #0077ff 0%, #0784f2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }
        .container {
            max-width: 1000px;
            margin: auto;
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        h1 {
            text-align: center;
            color: #2c3e50;
            font-size: 2em;
            margin-bottom: 10px;
        }
        .subtitle {
            text-align: center;
            color: #7f8c8d;
            margin-bottom: 30px;
            font-size: 0.9em;
        }
        .btn-tambah {
            background: linear-gradient(135deg, #0077ff 0%, #0784f2 100%);
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 25px;
            display: inline-block;
            margin-bottom: 25px;
            font-weight: bold;
            transition: transform 0.2s;
        }
        .btn-tambah:hover {
            transform: translateY(-2px);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 10px;
            overflow: hidden;
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
        }
        th {
            background: linear-gradient(135deg, #0077ff 0%, #0784f2 100%);
            color: white;
            font-weight: bold;
        }
        tr {
            border-bottom: 1px solid #ecf0f1;
        }
        tr:hover {
            background: #f8f9fa;
        }
        .badge {
            background: #27ae60;
            color: white;
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 0.8em;
            display: inline-block;
        }
        footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ecf0f1;
            color: #7f8c8d;
            font-size: 0.8em;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1> Perpustakaan Digital</h1>
        <div class="subtitle">Kelola koleksi buku Anda</div>
        
        <a href="/buku/create" class="btn-tambah">+ Tambah Buku Baru</a>
        
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Tahun</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($buku as $item)
                <tr>
                    <td>{{ $item['id'] }}</td>
                    <td><strong>{{ $item['judul'] }}</strong></td>
                    <td>{{ $item['penulis'] }}</td>
                    <td>{{ $item['tahun'] }}</td>
                    <td><span class="badge">Tersedia</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        <footer>
            Total Buku: {{ count($buku) }} | Sistem Informasi Perpustakaan
        </footer>
    </div>
</body>
</html>