<!DOCTYPE html>
<html>
<head>
    <title>Daftar Kode Tindakan Terapi</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f3f3f3; }
        tr:nth-child(even) { background-color: #fafafa; }
    </style>
</head>
<body>
    <h1>Daftar Kode Tindakan Terapi</h1>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Kode</th>
                <th>Nama Tindakan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->kode }}</td>
                    <td>{{ $item->nama_tindakan }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
