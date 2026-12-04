<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Arsip - PDF</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 20px; }
        .header { text-align: center; border-bottom: 3px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        .header h3 { margin: 0; font-size: 18px; }
        .header p { margin: 5px 0 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        @media print {
            @page { size: landscape; margin: 15px; }
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <h3>DINAS PERPUSTAKAAN DAN KEARSIPAN</h3>
        <h4>KOTA CIREBON</h4>
        <p>Laporan Data Arsip | Dicetak: {{ date('d F Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nomor Arsip</th>
                <th>Judul Arsip</th>
                <th>Klasifikasi</th>
                <th>Lokasi</th>
                <th>Tanggal Input</th>
            </tr>
        </thead>
        <tbody>
            @foreach($arsips as $index => $a)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $a->nomor_arsip }}</td>
                <td>{{ $a->judul_arsip }}</td>
                <td>{{ $a->klasifikasi->name ?? '-' }}</td>
                <td>{{ $a->lokasi->name ?? '-' }}</td>
                <td>{{ \Carbon\Carbon::parse($a->created_at)->format('d-m-Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>