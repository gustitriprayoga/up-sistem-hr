<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Presensi;
use App\Models\UnitKerja;
use App\Models\UserDetail;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class PresensiExportController extends Controller
{
    /**
     * Export rekap presensi bulanan ke CSV
     */
    public function exportCsv(Request $request)
    {
        $bulan = $request->input('bulan', Carbon::now()->format('Y-m'));
        $unitKerjaId = $request->input('unit_kerja_id');
        
        $query = Presensi::with(['userDetail.user', 'userDetail.unitKerja', 'lokasi'])
            ->whereYear('tanggal', Carbon::parse($bulan)->year)
            ->whereMonth('tanggal', Carbon::parse($bulan)->month);

        if ($unitKerjaId) {
            $query->whereHas('userDetail', function($q) use ($unitKerjaId) {
                $q->where('unit_kerja_id', $unitKerjaId);
            });
        }

        $presensi = $query->orderBy('tanggal', 'asc')->get();

        // Generate CSV
        $filename = 'rekap_presensi_' . $bulan . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function() use ($presensi) {
            $file = fopen('php://output', 'w');
            
            // BOM untuk UTF-8 agar Excel bisa baca karakter Indonesia
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Header CSV
            fputcsv($file, [
                'No',
                'Tanggal',
                'Nama Pegawai',
                'NIP/NIDN',
                'Unit Kerja',
                'Jam Masuk',
                'Jam Keluar',
                'Status',
                'Terlambat (Menit)',
                'Lokasi Absensi',
                'Keterangan',
                'Diverifikasi'
            ]);

            // Data rows
            $no = 1;
            foreach ($presensi as $item) {
                fputcsv($file, [
                    $no++,
                    Carbon::parse($item->tanggal)->format('d/m/Y'),
                    $item->userDetail->user->name ?? '-',
                    $item->userDetail->nip ?? $item->userDetail->nidn ?? '-',
                    $item->userDetail->unitKerja->nama ?? '-',
                    $item->jam_masuk ? Carbon::parse($item->jam_masuk)->format('H:i') : '-',
                    $item->jam_keluar ? Carbon::parse($item->jam_keluar)->format('H:i') : '-',
                    ucfirst($item->status),
                    $item->terlambat ?? 0,
                    $item->lokasi->nama ?? '-',
                    $item->keterangan ?? '-',
                    $item->diverifikasi ? 'Ya' : 'Belum'
                ]);
            }

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    /**
     * Export rekap per unit kerja
     */
    public function exportPerUnit(Request $request)
    {
        $bulan = $request->input('bulan', Carbon::now()->format('Y-m'));
        $year = Carbon::parse($bulan)->year;
        $month = Carbon::parse($bulan)->month;

        $unitKerja = UnitKerja::with(['userDetails.user'])->get();

        $filename = 'rekap_per_unit_' . $bulan . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function() use ($unitKerja, $year, $month) {
            $file = fopen('php://output', 'w');
            
            // BOM untuk UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Header CSV
            fputcsv($file, [
                'No',
                'Unit Kerja',
                'Total Pegawai',
                'Total Hadir',
                'Total Terlambat',
                'Total Izin',
                'Total Sakit',
                'Total Cuti',
                'Total Alpha',
                'Persentase Kehadiran'
            ]);

            $no = 1;
            foreach ($unitKerja as $unit) {
                $totalPegawai = $unit->userDetails->count();
                
                if ($totalPegawai == 0) continue;

                $userDetailIds = $unit->userDetails->pluck('id');

                $totalHadir = Presensi::whereIn('user_detail_id', $userDetailIds)
                    ->whereYear('tanggal', $year)
                    ->whereMonth('tanggal', $month)
                    ->where('status', 'hadir')
                    ->count();

                $totalTerlambat = Presensi::whereIn('user_detail_id', $userDetailIds)
                    ->whereYear('tanggal', $year)
                    ->whereMonth('tanggal', $month)
                    ->where('status', 'terlambat')
                    ->count();

                $totalIzin = Presensi::whereIn('user_detail_id', $userDetailIds)
                    ->whereYear('tanggal', $year)
                    ->whereMonth('tanggal', $month)
                    ->where('status', 'izin')
                    ->count();

                $totalSakit = Presensi::whereIn('user_detail_id', $userDetailIds)
                    ->whereYear('tanggal', $year)
                    ->whereMonth('tanggal', $month)
                    ->where('status', 'sakit')
                    ->count();

                $totalCuti = Presensi::whereIn('user_detail_id', $userDetailIds)
                    ->whereYear('tanggal', $year)
                    ->whereMonth('tanggal', $month)
                    ->where('status', 'cuti')
                    ->count();

                $totalAlpha = Presensi::whereIn('user_detail_id', $userDetailIds)
                    ->whereYear('tanggal', $year)
                    ->whereMonth('tanggal', $month)
                    ->where('status', 'alpa')
                    ->count();

                $totalKehadiran = $totalHadir + $totalTerlambat;
                $totalHariKerja = Carbon::parse("$year-$month-01")->daysInMonth * $totalPegawai;
                $persentase = $totalHariKerja > 0 ? round(($totalKehadiran / $totalHariKerja) * 100, 2) : 0;

                fputcsv($file, [
                    $no++,
                    $unit->nama,
                    $totalPegawai,
                    $totalHadir,
                    $totalTerlambat,
                    $totalIzin,
                    $totalSakit,
                    $totalCuti,
                    $totalAlpha,
                    $persentase . '%'
                ]);
            }

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    /**
     * Export laporan keterlambatan
     */
    public function exportLaporan(Request $request)
    {
        $bulan = $request->input('bulan', Carbon::now()->format('Y-m'));
        $year = Carbon::parse($bulan)->year;
        $month = Carbon::parse($bulan)->month;

        // Ambil data keterlambatan
        $keterlambatan = Presensi::with(['userDetail.user', 'userDetail.unitKerja'])
            ->whereYear('tanggal', $year)
            ->whereMonth('tanggal', $month)
            ->where(function($q) {
                $q->where('status', 'terlambat')
                  ->orWhere('terlambat', '>', 0);
            })
            ->get()
            ->groupBy('user_detail_id')
            ->map(function($items) {
                $userDetail = $items->first()->userDetail;
                return [
                    'nama' => $userDetail->user->name ?? '-',
                    'nip' => $userDetail->nip ?? $userDetail->nidn ?? '-',
                    'unit_kerja' => $userDetail->unitKerja->nama ?? '-',
                    'frekuensi' => $items->count(),
                    'total_menit' => $items->sum('terlambat'),
                    'rata_rata' => round($items->avg('terlambat'), 2)
                ];
            })
            ->sortByDesc('total_menit')
            ->values();

        $filename = 'laporan_keterlambatan_' . $bulan . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function() use ($keterlambatan) {
            $file = fopen('php://output', 'w');
            
            // BOM untuk UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Header CSV
            fputcsv($file, [
                'Ranking',
                'Nama Pegawai',
                'NIP/NIDN',
                'Unit Kerja',
                'Frekuensi Terlambat',
                'Total Menit Terlambat',
                'Rata-rata Terlambat (Menit)',
                'Denda (Rp 1.000/menit)'
            ]);

            $ranking = 1;
            foreach ($keterlambatan as $item) {
                $denda = $item['total_menit'] * 1000;
                
                fputcsv($file, [
                    $ranking++,
                    $item['nama'],
                    $item['nip'],
                    $item['unit_kerja'],
                    $item['frekuensi'],
                    $item['total_menit'],
                    $item['rata_rata'],
                    'Rp ' . number_format($denda, 0, ',', '.')
                ]);
            }

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }
}
