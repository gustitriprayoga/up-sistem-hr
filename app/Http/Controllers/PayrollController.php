<?php

namespace App\Http\Controllers;

use App\Models\DetailPenggajian;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PayrollController extends Controller
{
    /**
     * Download payslip as PDF.
     */
    public function downloadSlip($id)
    {
        $detail = DetailPenggajian::with(['penggajian', 'userDetail.user', 'userDetail.unitKerja', 'items'])
            ->findOrFail($id);

        // Jika file sudah pernah dibuat dan ada di storage, langsung unduh (menghemat CPU)
        if ($detail->pdf_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($detail->pdf_path)) {
            return \Illuminate\Support\Facades\Storage::disk('public')->download($detail->pdf_path);
        }

        // Jika belum ada, buat secara sinkron (langsung)
        $pdf = Pdf::loadView('pdf.slip-gaji', compact('detail'))
            ->setPaper('a4', 'portrait');

        $directory = 'slip-gaji/' . $detail->penggajian->tahun . '/' . sprintf('%02d', $detail->penggajian->bulan) . '/';
        $fileName = $directory . 'Slip_Gaji_' . Str::slug($detail->userDetail->nama_lengkap) . '_' . Str::random(8) . '.pdf';

        // Simpan ke storage untuk cache di masa mendatang
        \Illuminate\Support\Facades\Storage::disk('public')->put($fileName, $pdf->output());

        // Update path ke database
        $detail->update([
            'pdf_path' => $fileName
        ]);

        return \Illuminate\Support\Facades\Storage::disk('public')->download($fileName);
    }

    /**
     * Stream payslip inside browser (inline).
     */
    public function streamSlip($id)
    {
        $detail = DetailPenggajian::with(['penggajian', 'userDetail.user', 'userDetail.unitKerja', 'items'])
            ->findOrFail($id);

        // Jika file sudah pernah dibuat dan ada di storage, langsung stream (inline)
        if ($detail->pdf_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($detail->pdf_path)) {
            $filePath = \Illuminate\Support\Facades\Storage::disk('public')->path($detail->pdf_path);
            return response()->file($filePath, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="Slip_Gaji.pdf"'
            ]);
        }

        // Jika belum ada, buat secara sinkron (langsung)
        $pdf = Pdf::loadView('pdf.slip-gaji', compact('detail'))
            ->setPaper('a4', 'portrait');

        $directory = 'slip-gaji/' . $detail->penggajian->tahun . '/' . sprintf('%02d', $detail->penggajian->bulan) . '/';
        $fileName = $directory . 'Slip_Gaji_' . Str::slug($detail->userDetail->nama_lengkap) . '_' . Str::random(8) . '.pdf';

        // Simpan ke storage untuk cache di masa mendatang
        \Illuminate\Support\Facades\Storage::disk('public')->put($fileName, $pdf->output());

        // Update path ke database
        $detail->update([
            'pdf_path' => $fileName
        ]);

        $filePath = \Illuminate\Support\Facades\Storage::disk('public')->path($fileName);
        return response()->file($filePath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="Slip_Gaji.pdf"'
        ]);
    }

    /**
     * Export monthly payroll recapitulation to Excel.
     */
    public function exportExcel($id)
    {
        $payroll = \App\Models\Penggajian::with([
            'details.userDetail.user',
            'details.userDetail.unitKerja',
            'details.items.komponenGaji',
            'pembuat',
            'penyetuju'
        ])->findOrFail($id);

        $details = $payroll->details;

        // Ambil semua jenis komponen gaji yang ada di payroll ini secara dinamis
        $allComponents = [];
        foreach ($details as $detail) {
            foreach ($detail->items as $item) {
                if ($item->komponenGaji) {
                    $allComponents[$item->komponenGaji->id] = [
                        'nama' => $item->komponenGaji->nama,
                        'tipe' => $item->komponenGaji->tipe, // pendapatan atau potongan
                    ];
                }
            }
        }

        // Pisahkan komponen pendapatan dan potongan
        $pendapatanComponents = array_filter($allComponents, fn($c) => $c['tipe'] === 'pendapatan');
        $potonganComponents = array_filter($allComponents, fn($c) => $c['tipe'] === 'potongan');

        $bulanNama = [
            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
            '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
            '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
        ];
        $periodeString = $bulanNama[sprintf('%02d', $payroll->bulan)] . ' ' . $payroll->tahun;

        // Mulai generate dokumen Excel via format HTML Spreadsheet dengan Excel Headers
        $html = '
        <html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">
        <head>
            <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
            <!--[if gte mso 9]>
            <xml>
                <x:ExcelWorkbook>
                    <x:ExcelWorksheets>
                        <x:ExcelWorksheet>
                            <x:Name>Rekapitulasi Gaji</x:Name>
                            <x:WorksheetOptions>
                                <x:DisplayGridlines/>
                            </x:WorksheetOptions>
                        </x:ExcelWorksheet>
                    </x:ExcelWorksheets>
                </x:ExcelWorkbook>
            </xml>
            <![endif]-->
            <style>
                body { font-family: "Segoe UI", Arial, sans-serif; }
                .title { font-size: 16px; font-weight: bold; text-align: center; text-transform: uppercase; }
                .subtitle { font-size: 12px; font-weight: bold; text-align: center; margin-bottom: 20px; color: #475569; }
                table { border-collapse: collapse; width: 100%; font-size: 11px; }
                th { background-color: #1e293b; color: #ffffff; border: 1px solid #cbd5e1; padding: 8px; font-weight: bold; text-align: center; }
                .header-pendapatan { background-color: #047857; color: #ffffff; }
                .header-potongan { background-color: #be123c; color: #ffffff; }
                .header-gaji-bersih { background-color: #4338ca; color: #ffffff; }
                td { border: 1px solid #cbd5e1; padding: 6px; }
                .text-center { text-align: center; }
                .text-right { text-align: right; }
                .bold { font-weight: bold; }
                .bg-total { background-color: #f1f5f9; font-weight: bold; }
                .num-format { mso-number-format:"\#\,\#\#0"; }
            </style>
        </head>
        <body>
            <div class="title">UNIVERSITAS PAHLAWAN TUANKU TAMBUSAI</div>
            <div class="title">REKAPITULASI GAJI PEGAWAI KARYAWAN</div>
            <div class="subtitle">PERIODE: ' . strtoupper($periodeString) . '</div>

            <table>
                <thead>
                    <tr>
                        <th rowspan="2" style="vertical-align: middle;">NO</th>
                        <th rowspan="2" style="vertical-align: middle;">NIP</th>
                        <th rowspan="2" style="vertical-align: middle;">NAMA PEGAWAI</th>
                        <th rowspan="2" style="vertical-align: middle;">UNIT KERJA</th>
                        <th colspan="' . count($pendapatanComponents) . '" class="header-pendapatan">PENDAPATAN / TUNJANGAN</th>
                        <th rowspan="2" class="header-pendapatan" style="vertical-align: middle;">TOTAL BRUTO</th>
                        <th colspan="' . count($potonganComponents) . '" class="header-potongan">POTONGAN & KEWAJIBAN</th>
                        <th rowspan="2" class="header-potongan" style="vertical-align: middle;">TOTAL POTONGAN</th>
                        <th rowspan="2" class="header-gaji-bersih" style="vertical-align: middle;">GAJI BERSIH (TAKE HOME PAY)</th>
                    </tr>
                    <tr>';
                    
                    // Kolom nama pendapatan
                    foreach ($pendapatanComponents as $comp) {
                        $html .= '<th class="header-pendapatan">' . strtoupper($comp['nama']) . '</th>';
                    }
                    // Kolom nama potongan
                    foreach ($potonganComponents as $comp) {
                        $html .= '<th class="header-potongan">' . strtoupper($comp['nama']) . '</th>';
                    }
                    
        $html .= '  </tr>
                </thead>
                <tbody>';

        $no = 1;
        $grandTotalPendapatan = array_fill_keys(array_keys($pendapatanComponents), 0);
        $grandTotalPotongan = array_fill_keys(array_keys($potonganComponents), 0);
        $grandTotalBruto = 0;
        $grandTotalPotonganSum = 0;
        $grandTotalNetto = 0;

        foreach ($details as $detail) {
            $user = $detail->userDetail->user;
            $unit = $detail->userDetail->unitKerja->nama ?? 'Unit Umum';
            
            $detailBruto = $detail->gaji_pokok + $detail->total_tunjangan;
            $detailPotongan = $detail->total_potongan;
            $detailNetto = $detail->gaji_bersih;

            $grandTotalBruto += $detailBruto;
            $grandTotalPotonganSum += $detailPotongan;
            $grandTotalNetto += $detailNetto;

            $html .= '<tr>
                        <td class="text-center">' . $no++ . '</td>
                        <td class="text-center">' . ($detail->userDetail->nip ?? '-') . '</td>
                        <td class="bold">' . ($detail->userDetail->nama_lengkap ?? $user->name) . '</td>
                        <td>' . $unit . '</td>';

            // Isian Pendapatan
            foreach ($pendapatanComponents as $compId => $comp) {
                $val = 0;
                // Khusus Gaji Pokok jika terdaftar sebagai komponen
                if (str_contains(strtolower($comp['nama']), 'pokok')) {
                    $val = $detail->gaji_pokok;
                } else {
                    $item = $detail->items->first(fn($i) => $i->komponen_gaji_id === $compId);
                    $val = $item ? $item->jumlah : 0;
                }
                $grandTotalPendapatan[$compId] += $val;
                $html .= '<td class="text-right num-format">' . $val . '</td>';
            }

            // Total Bruto
            $html .= '<td class="text-right bold num-format" style="background-color: #ecfdf5;">' . $detailBruto . '</td>';

            // Isian Potongan
            foreach ($potonganComponents as $compId => $comp) {
                $item = $detail->items->first(fn($i) => $i->komponen_gaji_id === $compId);
                $val = $item ? $item->jumlah : 0;
                $grandTotalPotongan[$compId] += $val;
                $html .= '<td class="text-right num-format">' . $val . '</td>';
            }

            // Total Potongan & Gaji Bersih
            $html .= '<td class="text-right bold num-format" style="background-color: #fff1f2;">' . $detailPotongan . '</td>';
            $html .= '<td class="text-right bold num-format" style="background-color: #e0e7ff;">' . $detailNetto . '</td>';
            $html .= '</tr>';
        }

        // Tambah Baris Total Keseluruhan (Grand Total)
        $html .= '<tr class="bg-total">
                    <td colspan="4" class="text-center bold">TOTAL KESELURUHAN</td>';
                    
        foreach ($pendapatanComponents as $compId => $comp) {
            $html .= '<td class="text-right num-format">' . $grandTotalPendapatan[$compId] . '</td>';
        }
        
        $html .= '<td class="text-right num-format" style="background-color: #d1fae5;">' . $grandTotalBruto . '</td>';

        foreach ($potonganComponents as $compId => $comp) {
            $html .= '<td class="text-right num-format">' . $grandTotalPotongan[$compId] . '</td>';
        }

        $html .= '<td class="text-right num-format" style="background-color: #ffe4e6;">' . $grandTotalPotonganSum . '</td>';
        $html .= '<td class="text-right num-format" style="background-color: #c7d2fe;">' . $grandTotalNetto . '</td>';
        $html .= '</tr>';

        $html .= '</tbody>
            </table>';

        // Bagian Tanda Tangan
        $tglSekarang = now()->translatedFormat('d F Y');
        $pembuatNama = $payroll->pembuat->name ?? 'Admin HR';
        $penyetujuNama = $payroll->penyetuju->name ?? 'Pimpinan Keuangan';

        $html .= '
        <br/><br/>
        <table style="border: none; width: 100%;">
            <tr style="border: none;">
                <td style="border: none; width: 50%; text-align: center;">
                    <p>Dibuat Oleh,</p>
                    <p style="margin-bottom: 50px;"><b>Staf Administrasi & HR</b></p>
                    <p><u>' . $pembuatNama . '</u></p>
                </td>
                <td style="border: none; width: 50%; text-align: center;">
                    <p>Bangkinang, ' . $tglSekarang . '</p>
                    <p style="margin-bottom: 50px;"><b>Pimpinan Keuangan / Rektor</b></p>
                    <p><u>' . $penyetujuNama . '</u></p>
                </td>
            </tr>
        </table>
        </body>
        </html>';

        $fileName = 'Rekap_Gaji_Periode_' . str_replace(' ', '_', $periodeString) . '.xls';

        return response($html)
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename="' . $fileName . '"')
            ->header('Cache-Control', 'max-age=0');
    }
}
