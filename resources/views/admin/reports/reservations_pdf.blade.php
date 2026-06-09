<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Reservasi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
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
            font-size: 10px;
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
            font-size: 9px;
            font-weight: bold;
        }
        /* Payment Status Badges */
        .payment-lunas { background-color: #d1fae5; color: #065f46; }
        .payment-dp { background-color: #fef3c7; color: #92400e; }
        .payment-belum { background-color: #f3f4f6; color: #374151; }
        .payment-batal { background-color: #fee2e2; color: #991b1b; }

        /* Reservation Status Badges */
        .status-selesai { background-color: #d1fae5; color: #065f46; }
        .status-berlangsung { background-color: #e0e7ff; color: #3730a3; }
        .status-menunggu { background-color: #f3f4f6; color: #374151; }
        .status-batal { background-color: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Laporan Reservasi / Penyewaan</h2>
        <p>Rental Mobil Carent</p>
        <p>Tanggal Cetak: {{ \Carbon\Carbon::now()->format('d M Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" width="5%">No</th>
                <th width="15%">Nama Penyewa</th>
                <th width="20%">Mobil (Merek & Plat)</th>
                <th width="15%">Tanggal Sewa</th>
                <th class="text-center" width="10%">Total Hari</th>
                <th class="text-right" width="15%">Total Biaya</th>
                <th class="text-center" width="10%">Pembayaran</th>
                <th class="text-center" width="10%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reservations as $index => $res)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $res->user->name ?? 'N/A' }}</td>
                <td>{{ $res->car->brand ?? '' }} {{ $res->car->model ?? '' }} ({{ $res->car->police_number ?? '' }})</td>
                <td>
                    {{ \Carbon\Carbon::parse($res->start_date)->format('d/m/Y') }} - <br>
                    {{ \Carbon\Carbon::parse($res->end_date)->format('d/m/Y') }}
                </td>
                <td class="text-center">{{ $res->total_days }} Hari</td>
                <td class="text-right">Rp {{ number_format($res->total_price, 0, ',', '.') }}</td>
                <td class="text-center">
                    @php
                        $paymentClass = 'payment-belum';
                        $paymentLabel = 'Belum Bayar';
                        if ($res->payment_status == 'dp') { $paymentClass = 'payment-dp'; $paymentLabel = 'DP'; }
                        if ($res->payment_status == 'lunas') { $paymentClass = 'payment-lunas'; $paymentLabel = 'Lunas'; }
                        if ($res->status == 'dibatalkan') { $paymentClass = 'payment-batal'; $paymentLabel = 'Dibatalkan'; }
                    @endphp
                    <span class="badge {{ $paymentClass }}">{{ $paymentLabel }}</span>
                </td>
                <td class="text-center">
                    @php
                        $statusClass = 'status-menunggu';
                        if (in_array($res->status, ['dikonfirmasi', 'sedang_berlangsung'])) $statusClass = 'status-berlangsung';
                        if ($res->status == 'selesai') $statusClass = 'status-selesai';
                        if ($res->status == 'dibatalkan') $statusClass = 'status-batal';
                    @endphp
                    <span class="badge {{ $statusClass }}">{{ ucfirst(str_replace('_', ' ', $res->status)) }}</span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center">Tidak ada data reservasi.</td>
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
