<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Booking</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            margin: 0;
            color: #333;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .filter-info {
            margin-bottom: 20px;
            padding: 10px;
            background-color: #f0f0f0;
            border-radius: 5px;
        }
        .stats {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-box {
            flex: 1;
            padding: 15px;
            background-color: #e8f5e9;
            border-left: 4px solid #4caf50;
        }
        .stat-label {
            font-size: 12px;
            color: #666;
            margin-bottom: 5px;
        }
        .stat-value {
            font-size: 20px;
            font-weight: bold;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table th {
            background-color: #333;
            color: white;
            padding: 12px;
            text-align: left;
            font-size: 12px;
        }
        table td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            font-size: 11px;
        }
        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN BOOKING LAPANGAN</h1>
        <p>{{ now()->format('d M Y H:i') }}</p>
    </div>

    @if($start_date || $end_date)
        <div class="filter-info">
            <strong>Filter Periode:</strong>
            @if($start_date)
                Dari {{ \Carbon\Carbon::parse($start_date)->format('d M Y') }}
            @endif
            @if($end_date)
                Sampai {{ \Carbon\Carbon::parse($end_date)->format('d M Y') }}
            @endif
        </div>
    @endif

    <div class="stats">
        <div class="stat-box">
            <div class="stat-label">Total Booking</div>
            <div class="stat-value">{{ $totalBookings }}</div>
        </div>
        <div class="stat-box">
            <div class="stat-label">Total Pendapatan</div>
            <div class="stat-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
        </div>
    </div>

    @if($bookings->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Lapangan</th>
                    <th>User</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Harga/Jam</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bookings as $index => $booking)
                    @php
                        $startTime = strtotime($booking->start_time);
                        $endTime = strtotime($booking->end_time);
                        $hours = ($endTime - $startTime) / 3600;
                        $total = $booking->field->price_per_hour * $hours;
                    @endphp
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $booking->field->name }}</td>
                        <td>{{ $booking->user->name }}</td>
                        <td>{{ \Carbon\Carbon::parse($booking->date)->format('d M Y') }}</td>
                        <td>{{ $booking->start_time }} - {{ $booking->end_time }}</td>
                        <td>Rp {{ number_format($booking->field->price_per_hour, 0, ',', '.') }}</td>
                        <td><strong>Rp {{ number_format($total, 0, ',', '.') }}</strong></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p style="text-align: center; color: #999; margin-top: 20px;">
            Tidak ada booking pada periode yang dipilih.
        </p>
    @endif

    <div class="footer">
        <p>Laporan ini dihasilkan secara otomatis dari sistem Field Reservation</p>
        <p>{{ now()->format('d M Y H:i') }}</p>
    </div>
</body>
</html>
