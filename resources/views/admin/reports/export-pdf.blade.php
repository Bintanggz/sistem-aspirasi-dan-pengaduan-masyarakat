<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Export PDF - Daftar Laporan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #0d6efd;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        h1 {
            color: #0d6efd;
        }
    </style>
</head>
<body>
    <h1>SAPAMAS - Daftar Laporan</h1>
    <p>Tanggal Export: {{ now()->format('d/m/Y H:i') }}</p>
    
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Judul</th>
                <th>Pembuat</th>
                <th>Kategori</th>
                <th>Lokasi</th>
                <th>Status</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reports as $report)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $report->title }}</td>
                    <td>{{ $report->user->name }}</td>
                    <td>{{ $report->category->name }}</td>
                    <td>{{ $report->location }}</td>
                    <td>{{ $report->status_label }}</td>
                    <td>{{ $report->created_at->format('d/m/Y H:i') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    
    <p style="margin-top: 20px;"><small>Catatan: Untuk export PDF yang lebih baik, install library dompdf/barryvdh-laravel-dompdf</small></p>
</body>
</html>

