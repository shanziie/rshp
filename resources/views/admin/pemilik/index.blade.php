<!DOCTYPE html>
<html>
<head>
    <title>Daftar Pemilik</title>
</head>
<body>
    <h1>Daftar Pemilik</h1>

    <table border="1">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pemilik</th>
                <th>Alamat</th>
                <th>No. WhatsApp</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pemilik as $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->user->nama }}</td>
                    <td>{{ $item->alamat }}</td>
                    <td>{{ $item->no_wa }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
