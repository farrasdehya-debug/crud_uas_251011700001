<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Film Bioskop</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #1e293b;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #1e293b;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 0 0 4px;
            font-size: 18px;
        }
        .header p {
            margin: 0;
            font-size: 11px;
            color: #64748b;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #cbd5e1;
            padding: 8px 10px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #1e293b;
            color: #ffffff;
            font-size: 11px;
            text-transform: uppercase;
        }
        tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .footer {
            margin-top: 20px;
            text-align: right;
            font-size: 10px;
            color: #64748b;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN DATA FILM BIOSKOP</h2>
        <p>CineData Bioskop &mdash; Dicetak pada {{ date('d/m/Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 35px;">No</th>
                <th style="width: 80px;">ID Film</th>
                <th>Judul</th>
                <th style="width: 100px;">Genre</th>
                <th>Sutradara</th>
                <th style="width: 80px;">Tahun Rilis</th>
                <th>Sinopsis</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($films as $index => $film)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $film->id_film }}</td>
                    <td><strong>{{ $film->judul }}</strong></td>
                    <td>{{ $film->genre }}</td>
                    <td>{{ $film->sutradara }}</td>
                    <td>{{ $film->tahun_rilis }}</td>
                    <td>{{ $film->sinopsis ?: '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center;">Belum ada data film.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Total Data: {{ $films->count() }} Film
    </div>
</body>
</html>
