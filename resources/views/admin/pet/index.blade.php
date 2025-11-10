<!DOCTYPE html>
<html>
<head>
    <title>Daftar Pet</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f3f3f3; }
        tr:nth-child(even) { background-color: #fafafa; }
    </style>
</head>
<body>
    <h1>Daftar Pet</h1>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Pet</th>
                <th>Jenis Hewan</th>
                <th>Ras Hewan</th>
                <th>Pemilik</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->nama_pet }}</td>
                    <td>{{ $item->jenis->nama_jenis ?? '-' }}</td>
                    <td>{{ $item->ras->nama_ras ?? '-' }}</td>
                    <td>{{ $item->pemilik->nama_pemilik ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
