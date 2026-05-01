<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Buku</title>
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
            max-width: 500px;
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
        label {
            font-weight: bold;
            display: block;
            margin-top: 20px;
            color: #2c3e50;
        }
        input {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 14px;
            transition: border 0.2s;
        }
        input:focus {
            outline: none;
            border-color: #0077ff;
        }
        button {
            width: 100%;
            background: linear-gradient(135deg, #0077ff 0%, #0784f2 100%);
            color: white;
            padding: 12px;
            border: none;
            border-radius: 25px;
            font-size: 16px;
            font-weight: bold;
            margin-top: 30px;
            cursor: pointer;
            transition: transform 0.2s;
        }
        button:hover {
            transform: translateY(-2px);
        }
        .btn-back {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #0077ff;
            text-decoration: none;
            font-weight: bold;
        }
        .btn-back:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1> Tambah Buku Baru</h1>
        <div class="subtitle">Masukkan informasi buku</div>
        
        <form method="POST" action="/buku">
            @csrf
            
            <label>Judul Buku</label>
            <input type="text" name="judul" placeholder="Contoh: Laskar Pelangi" required>
            
            <label>Penulis</label>
            <input type="text" name="penulis" placeholder="Contoh: Andrea Hirata" required>
            
            <label>Tahun Terbit</label>
            <input type="number" name="tahun" placeholder="Contoh: 2005" required>
            
            <button type="submit"> Simpan Buku</button>
        </form>
        
        <a href="/" class="btn-back">← Kembali ke Daftar Buku</a>
    </div>
</body>
</html>