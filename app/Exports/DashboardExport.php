<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class DashboardExport implements FromArray, WithHeadings, WithTitle, WithStyles, ShouldAutoSize
{
    public function array(): array
    {
        $data = [];

        // Ringkasan statistik
        $data[] = ['RINGKASAN STATISTIK DASHBOARD'];
        $data[] = ['Total Pengguna', Schema::hasTable('users')
            ? DB::table('users')->where('role', 'user')->count() : 0];
        $data[] = ['Total Layanan', Schema::hasTable('services')
            ? DB::table('services')->count() : 0];
        $data[] = ['Total Booking', Schema::hasTable('bookings')
            ? DB::table('bookings')->count() : 0];
        $data[] = ['Booking Pending', Schema::hasTable('bookings')
            ? DB::table('bookings')->where('status', 'pending')->count() : 0];
        $data[] = ['Booking Confirmed', Schema::hasTable('bookings')
            ? DB::table('bookings')->where('status', 'confirmed')->count() : 0];
        $data[] = ['Total Review', Schema::hasTable('reviews')
            ? DB::table('reviews')->count() : 0];
        $data[] = ['Rata-rata Rating', Schema::hasTable('reviews') && DB::table('reviews')->exists()
            ? round((float) DB::table('reviews')->avg('rating'), 1) : 0];

        $data[] = [];
        $data[] = ['JUMLAH BOOKING PER BULAN'];
        $data[] = ['Bulan', 'Jumlah Booking'];

        $monthNames = [
            'Januari', 'Februari', 'Maret', 'April',
            'Mei', 'Juni', 'Juli', 'Agustus',
            'September', 'Oktober', 'November', 'Desember'
        ];

        $monthlyBookings = [];

        if (Schema::hasTable('bookings') && Schema::hasColumn('bookings', 'event_date')) {
            $monthlyBookings = DB::table('bookings')
                ->selectRaw('MONTH(event_date) as month, COUNT(*) as total')
                ->whereYear('event_date', now()->year)
                ->groupByRaw('MONTH(event_date)')
                ->pluck('total', 'month')
                ->all();
        }

        foreach ($monthNames as $index => $month) {
            $data[] = [$month, (int) ($monthlyBookings[$index + 1] ?? 0)];
        }

        // Layanan terlaris
        $data[] = [];
        $data[] = ['DAFTAR LAYANAN TERLARIS'];
        $data[] = ['Nama Layanan', 'Jumlah Booking'];

        if (Schema::hasTable('bookings') && Schema::hasTable('services')) {
            $services = DB::table('bookings')
                ->join('services', 'bookings.service_id', '=', 'services.id')
                ->select('services.name', DB::raw('COUNT(bookings.id) as total'))
                ->groupBy('services.id', 'services.name')
                ->orderByDesc('total')
                ->limit(5)
                ->get();

            foreach ($services as $service) {
                $data[] = [$service->name, (int) $service->total];
            }
        }

        // Booking terbaru
        $data[] = [];
        $data[] = ['DAFTAR BOOKING TERBARU'];
        $data[] = ['ID Booking', 'Tanggal Acara', 'Waktu Acara', 'Status', 'Layanan'];

        if (Schema::hasTable('bookings')) {
            $bookings = DB::table('bookings')
                ->select('bookings.*')
                ->when(Schema::hasTable('services'), function ($query) {
                    $query->leftJoin('services', 'bookings.service_id', '=', 'services.id')
                        ->addSelect('services.name as service_name');
                })
                ->orderByDesc('bookings.created_at')
                ->orderByDesc('bookings.id')
                ->limit(6)
                ->get();

            foreach ($bookings as $booking) {
                $data[] = [
                    $booking->id,
                    $booking->event_date ?? '-',
                    $booking->event_time ?? '-',
                    $booking->status ?? '-',
                    $booking->service_name ?? '-',
                ];
            }
        }

        return $data;
    }

    public function headings(): array
    {
        return [];
    }

    public function title(): string
    {
        return 'Laporan Dashboard';
    }

    public function styles(Worksheet $sheet): ?array
    {
        $lastRow = $sheet->getHighestRow();
        $lastColumn = $sheet->getHighestColumn();

        // Font utama
        $sheet->getStyle("A1:{$lastColumn}{$lastRow}")
            ->getFont()
            ->setName('Arial')
            ->setSize(10)
            ->getColor()
            ->setRGB('493431');

        // Judul utama
        $sheet->mergeCells('A1:E1');
        $sheet->getStyle('A1:E1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 16,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '493431'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(32);

        // Judul bagian
        $sectionRows = [9, 25, 34];

        foreach ($sectionRows as $row) {
            if ($row <= $lastRow) {
                $sheet->mergeCells("A{$row}:E{$row}");
                $sheet->getStyle("A{$row}:E{$row}")->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'color' => ['rgb' => '493431'],
                        'size' => 11,
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'F2C9C4'],
                    ],
                    'alignment' => [
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);
                $sheet->getRowDimension($row)->setRowHeight(23);
            }
        }

        // Header tabel
        $headerRows = [10, 26, 35];

        foreach ($headerRows as $row) {
            if ($row <= $lastRow) {
                $sheet->getStyle("A{$row}:E{$row}")->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'color' => ['rgb' => 'FFFFFF'],
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'C9807C'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);
            }
        }

        // Border dan perataan data
        $sheet->getStyle("A2:{$lastColumn}{$lastRow}")
            ->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => 'EADBD7'],
                    ],
                ],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ]);

        // Kolom angka
        $sheet->getStyle("B2:B8")
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->getStyle("B11:B22")
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->getStyle("B27:B33")
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Tampilan tabel booking
        if ($lastRow >= 36) {
            $sheet->getStyle("A36:E{$lastRow}")
                ->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        // Tinggi baris data
        for ($row = 2; $row <= $lastRow; $row++) {
            $sheet->getRowDimension($row)->setRowHeight(21);
        }

        // Bekukan baris judul
        $sheet->freezePane('A2');
        return [];
    }
}
