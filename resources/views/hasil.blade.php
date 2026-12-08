<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa dari Session</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 50px; background-color: #f4f6f9; }
        .card { max-width: 400px; margin: auto; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .info { background: #edf2f7; padding: 15px; border-radius: 6px; margin-bottom: 15px; }
        a { display: inline-block; text-decoration: none; color: #e3342f; font-weight: bold; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Data Mahasiswa (Session)</h2>
        <div class="info">
            <p><strong>Nama:</strong> {{ $nama }}</p>
            <p><strong>NIM:</strong> {{ $nim }}</p>
        </div>
        <a href="{{ route('form') }}">&larr; Kembali ke Form Input</a>
    </div>
</body>
</html>