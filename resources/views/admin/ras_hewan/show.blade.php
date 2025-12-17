<!DOCTYPE html>
<html>
<head>
    <title>Detail Ras Hewan</title>
</head>
<body>
    <h1>Detail Ras Hewan</h1>
    <p><strong>ID:</strong> {{ $item->id }}</p>
    <p><strong>Nama Ras:</strong> {{ $item->nama_ras }}</p>
    <a href="{{ route('rashewan.index') }}">← Kembali ke Daftar</a>
</body>
</html>
