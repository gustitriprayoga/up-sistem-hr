<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Slip Gaji - {{ $detail->userDetail->nama_lengkap }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 12px;
            color: #333;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #444;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            text-transform: uppercase;
            color: #1e293b;
        }
        .header p {
            margin: 5px 0 0;
            font-size: 10px;
            color: #64748b;
        }
        .slip-title {
            text-align: center;
            margin-bottom: 20px;
        }
        .slip-title h2 {
            margin: 0;
            font-size: 16px;
            text-decoration: underline;
        }
        .info-section {
            width: 100%;
            margin-bottom: 20px;
        }
        .info-section td {
            vertical-align: top;
            padding: 2px 0;
        }
        .content-section {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .content-section th {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 8px;
            text-align: left;
            font-weight: bold;
        }
        .content-section td {
            border: 1px solid #e2e8f0;
            padding: 8px;
        }
        .category-header {
            background-color: #f1f5f9;
            font-weight: bold;
        }
        .total-row {
            font-weight: bold;
            background-color: #f8fafc;
        }
        .netto-box {
            margin-top: 10px;
            border: 2px solid #1e293b;
            padding: 10px;
            text-align: center;
            background-color: #f1f5f9;
        }
        .netto-box h3 {
            margin: 0;
            font-size: 14px;
        }
        .footer {
            margin-top: 40px;
            width: 100%;
        }
        .signature-box {
            text-align: center;
            width: 200px;
        }
        .text-right {
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>UNIVERSITAS PAHLAWAN TUANKU TAMBUSAI</h1>
        <p>Jl. Tuanku Tambusai No. 23 Bangkinang, Kampar, Riau</p>
        <p>Email: info@universitaspahlawan.ac.id | Website: www.universitaspahlawan.ac.id</p>
    </div>

    <div class="slip-title">
        <h2>SLIP GAJI PEGAWAI</h2>
        <p>Periode: {{ \Carbon\Carbon::create(null, $detail->penggajian->bulan)->translatedFormat('F') }} {{ $detail->penggajian->tahun }}</p>
    </div>

    <table class="info-section">
        <tr>
            <td style="width: 15%">Nama</td>
            <td style="width: 2%">:</td>
            <td style="width: 33%"><strong>{{ $detail->userDetail->nama_lengkap }}</strong></td>
            <td style="width: 15%">Unit Kerja</td>
            <td style="width: 2%">:</td>
            <td style="width: 33%">{{ $detail->user->userDetail->unitKerja->nama ?? '-' }}</td>
        </tr>
        <tr>
            <td>NIDN/NIP</td>
            <td>:</td>
            <td>{{ $detail->user->userDetail->nip ?? '-' }}</td>
            <td>Jabatan</td>
            <td>:</td>
            <td>{{ $detail->user->userDetail->jabatan->nama ?? '-' }}</td>
        </tr>
        <tr>
            <td>Bank / No. Rek</td>
            <td>:</td>
            <td colspan="4">{{ $detail->bank_tujuan ?? '-' }} / {{ $detail->no_rekening_tujuan ?? '-' }}</td>
        </tr>
    </table>

    <table class="content-section">
        <thead>
            <tr>
                <th style="width: 70%">Deskripsi Komponen</th>
                <th style="width: 30%" class="text-right">Jumlah (IDR)</th>
            </tr>
        </thead>
        <tbody>
            <tr class="category-header">
                <td colspan="2">PENDAPATAN</td>
            </tr>
            @foreach($detail->items->where('jenis', 'pendapatan') as $item)
            <tr>
                <td>{{ $item->nama_komponen }}</td>
                <td class="text-right">{{ number_format($item->nilai, 0, ',', '.') }}</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td>Total Pendapatan (A)</td>
                <td class="text-right">{{ number_format($detail->total_pendapatan, 0, ',', '.') }}</td>
            </tr>

            <tr class="category-header">
                <td colspan="2">POTONGAN</td>
            </tr>
            @foreach($detail->items->where('jenis', 'potongan') as $item)
            <tr>
                <td>{{ $item->nama_komponen }}</td>
                <td class="text-right">({{ number_format($item->nilai, 0, ',', '.') }})</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td>Total Potongan (B)</td>
                <td class="text-right">({{ number_format($detail->total_potongan, 0, ',', '.') }})</td>
            </tr>
        </tbody>
    </table>

    <div class="netto-box">
        <h3>Penerimaan Bersih (A - B): Rp {{ number_format($detail->gaji_bersih, 0, ',', '.') }}</h3>
        <p style="font-style: italic; margin-top: 5px; font-size: 11px;">
            Terbilang: {{ ucfirst(trim(App\Helpers\Terbilang::make($detail->gaji_bersih))) }} Rupiah
        </p>
    </div>

    <table class="footer">
        <tr>
            <td style="width: 60%">
                <p style="font-size: 10px; color: #64748b;">
                    * Slip gaji ini dihasilkan secara otomatis oleh sistem HR UP.<br>
                    * Dicetak pada: {{ now()->translatedFormat('d F Y H:i:s') }}
                </p>
            </td>
            <td style="width: 40%">
                <div class="signature-box" style="float: right;">
                    <p>Bangkinang, {{ now()->translatedFormat('d F Y') }}</p>
                    <p>Biro Keuangan,</p>
                    <br><br><br>
                    <p><strong>( ____________________ )</strong></p>
                </div>
            </td>
        </tr>
    </table>
</body>
</html>
