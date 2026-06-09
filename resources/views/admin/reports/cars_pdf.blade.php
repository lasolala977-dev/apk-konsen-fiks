<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Daftar Mobil</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h2 {
            margin: 0;
            color: #f97316; /* Orange 500 */
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f3f4f6; /* Gray 100 */
            color: #374151; /* Gray 700 */
            text-transform: uppercase;
            font-size: 11px;
        }
        tr:nth-child(even) {
            background-color: #f9fafb; /* Gray 50 */
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .footer {
            margin-top: 30px;
            font-size: 10px;
            text-align: right;
            color: #888;
        }
        .badge {
            padding: 3px 6px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: bold;
        }
        .badge-tersedia { background-color: #d1fae5; color: #065f46; } /* Green */
        .badge-disewa { background-color: #fef3c7; color: #92400e; } /* Yellow */
        .badge-perbaikan { background-color: #fee2e2; color: #991b1b; } /* Red */
    </style>
</head>
<body>
    <div class="header">
        <h2>Laporan Daftar Mobil</h2>
        <p>Rental Mobil Carent</p>
        <p>Tanggal Cetak: {{ \Carbon\Carbon::now()->format('d M Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" width="5%">No</th>
                <th width="20%">Merek & Model</th>
                <th width="15%">Plat Nomor</th>
                <th width="10%">Kategori</th>
                <th width="15%">Transmisi</th>
                <th class="text-right" width="20%">Harga Sewa/Hari</th>
                <th class="text-center" width="15%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($cars as $index => $car)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $car->brand }} {{ $car->model }}</td>
                <td>{{ $car->police_number }}</td>
                <td>{{ ucfirst($car->category) }}</td>
                <td>{{ ucfirst($car->transmission) }}</td>
                <td class="text-right">Rp {{ number_format($car->price_per_day, 0, ',', '.') }}</td>
                <td class="text-center">
                    @php
                        $badgeClass = 'badge-tersedia';
                        if ($car->status == 'disewa') $badgeClass = 'badge-disewa';
                        if ($car->status == 'perbaikan') $badgeClass = 'badge-perbaikan';
                    @endphp
                    <span class="badge {{ $badgeClass }}">{{ ucfirst($car->status) }}</span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Tidak ada data mobil.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak oleh Sistem pada {{ \Carbon\Carbon::now()->format('d/m/Y H:i:s') }}
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>
