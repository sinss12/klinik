<!DOCTYPE html>
<html>
<head>
    <title>Detail Pasien - {{ $patient->name }}</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        h2 { text-align: center; }
    </style>
</head>
<body>
    <h2>Data Pasien</h2>
    <table>
        <tr><th>No. RM</th><td>{{ $patient->code }}</td></tr>
        <tr><th>Nama</th><td>{{ $patient->name }}</td></tr>
        <tr><th>Jenis Kelamin</th><td>{{ $patient->gender }}</td></tr>
        <tr><th>Tanggal Lahir</th><td>{{ \Carbon\Carbon::parse($patient->birthdate)->translatedFormat('d F Y') }}</td></tr>
        <tr><th>No. HP</th><td>{{ $patient->phone }}</td></tr>
        <tr><th>Alamat</th><td>{{ $patient->address }}</td></tr>
        <tr><th>Total Kunjungan</th><td>{{ $patient->visits }} kali</td></tr>
        <tr><th>Status</th><td>{{ $patient->status }}</td></tr>
    </table>
</body>
</html>
