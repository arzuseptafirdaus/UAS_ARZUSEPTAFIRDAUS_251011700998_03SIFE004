<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data User — Akai Ramen</title>
    <style>
        @page {
            margin: 28px 32px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1c1917;
            margin: 0;
            padding: 0;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 3px solid #c81d25;
            padding-bottom: 14px;
            margin-bottom: 18px;
        }

        .brand-title {
            font-size: 20px;
            font-weight: bold;
            letter-spacing: 2px;
            color: #0c0b0a;
            margin: 0;
        }

        .brand-sub {
            font-size: 9px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #78716c;
            margin-top: 3px;
        }

        .report-title {
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
            color: #c81d25;
            text-align: right;
            margin: 0;
        }

        .report-meta {
            font-size: 9px;
            color: #57534e;
            text-align: right;
            margin-top: 4px;
        }

        .summary-box {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
            background-color: #f5f5f4;
            border: 1px solid #e7e5e4;
        }

        .summary-box td {
            padding: 10px 14px;
            font-size: 10px;
        }

        .summary-label {
            color: #78716c;
            text-transform: uppercase;
            font-size: 8px;
            letter-spacing: 1px;
        }

        .summary-value {
            font-size: 13px;
            font-weight: bold;
            color: #0c0b0a;
            margin-top: 2px;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table th {
            background-color: #141110;
            color: #f2eae1;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 9px 8px;
            text-align: center;
            border-bottom: 2px solid #c81d25;
        }

        .data-table td {
            padding: 8px;
            border-bottom: 1px solid #e7e5e4;
            font-size: 10px;
            vertical-align: middle;
        }

        .data-table tr:nth-child(even) td {
            background-color: #fafaf9;
        }

        .text-center {
            text-align: center;
        }

        .badge-role {
            display: inline-block;
            padding: 2px 7px;
            background-color: #fef2f2;
            color: #c81d25;
            border: 1px solid #fecaca;
            border-radius: 4px;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .footer {
            margin-top: 28px;
            width: 100%;
            border-collapse: collapse;
            font-size: 9px;
            color: #78716c;
        }

        .signature {
            text-align: right;
            color: #1c1917;
        }

        .signature-line {
            margin-top: 42px;
            font-weight: bold;
            border-top: 1px solid #a8a29e;
            display: inline-block;
            padding-top: 4px;
            min-width: 140px;
            text-align: center;
        }
    </style>
</head>
<body>

    <table class="header-table">
        <tr>
            <td>
                <div class="brand-title">AKAI RAMEN</div>
                <div class="brand-sub">Tokyo Spicy Noodle Bar &bull; Admin Report</div>
            </td>
            <td>
                <div class="report-title">Laporan Data User</div>
                <div class="report-meta">
                    Dicetak: {{ now('Asia/Jakarta')->format('d M Y, H:i') }} WIB<br>
                    Oleh: {{ auth()->user()->name ?? 'Admin' }}
                </div>
            </td>
        </tr>
    </table>

    <table class="summary-box">
        <tr>
            <td style="width: 50%;">
                <div class="summary-label">Total Akun Terdaftar</div>
                <div class="summary-value">{{ $users->count() }} Pengguna</div>
            </td>
            <td style="width: 50%; text-align: right;">
                <div class="summary-label">Status Sistem</div>
                <div class="summary-value">Aktif &bull; Admin Access</div>
            </td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 15%;">Username</th>
                <th style="width: 18%;">Nama</th>
                <th style="width: 22%;">Email</th>
                <th style="width: 14%;">No. Telp</th>
                <th style="width: 18%;">Alamat</th>
                <th style="width: 8%;">Role</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $index => $user)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center"><strong>{{ '@' . ($user->username ?? '-') }}</strong></td>
                    <td>{{ $user->name ?? '-' }}</td>
                    <td>{{ $user->email ?? '-' }}</td>
                    <td class="text-center">{{ $user->no_telp ?? '-' }}</td>
                    <td>{{ $user->alamat ?? '-' }}</td>
                    <td class="text-center">
                        <span class="badge-role">{{ $user->role ?? 'admin' }}</span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center" style="padding: 20px; color: #78716c;">
                        Belum ada data user yang terdaftar.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="footer">
        <tr>
            <td style="vertical-align: bottom;">
                Akai Ramen &bull; SF | Engine<br>
                Dokumen ini digenerate otomatis oleh sistem.
            </td>
            <td class="signature">
                Mengetahui,<br>
                <span class="signature-line">{{ auth()->user()->name ?? 'Kepala Pengelola' }}</span>
            </td>
        </tr>
    </table>

</body>
</html>