<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Mpdf\Mpdf;

class ReportController extends Controller
{
    /**
     * Total pendapatan (transaksi berstatus "success") per minggu, N minggu terakhir
     * termasuk minggu berjalan. Dipakai untuk chart karena data dummy sekarang hanya
     * mencakup 2 bulan terakhir — bar bulanan terlalu sedikit (cuma 2 batang), jadi
     * dipecah per minggu supaya trennya lebih kelihatan.
     * Return: ['labels' => ['30 Jun', '07 Jul', ...], 'data' => [120000, 340000, ...]]
     */
    public static function getWeeklyRevenue(int $weeks = 9): array
    {
        $end = now()->endOfWeek();
        $start = now()->subWeeks($weeks - 1)->startOfWeek();

        // Ambil semua transaksi sukses dalam rentang, lalu kelompokkan per minggu di
        // sisi PHP (bukan pakai fungsi tanggal khusus MySQL) supaya portable ke DB lain.
        $transactions = Transaction::where('status', 'success')
            ->whereBetween('created_at', [$start, $end])
            ->get(['amount', 'created_at']);

        $labels = [];
        $data = [];
        $cursor = $start->copy();

        while ($cursor <= $end) {
            $weekStart = $cursor->copy();
            $weekEnd = $cursor->copy()->endOfWeek();

            $total = $transactions
                ->filter(fn ($t) => $t->created_at->between($weekStart, $weekEnd))
                ->sum('amount');

            $labels[] = $weekStart->format('d/m');
            $data[] = (int) $total;

            $cursor->addWeek();
        }

        return ['labels' => $labels, 'data' => $data];
    }

    /**
     * Export laporan penjualan ke PDF (mPDF): ringkasan angka, chart pendapatan
     * mingguan (digambar sebagai SVG murni PHP), dan tabel seluruh transaksi.
     */
    public function export(Request $request)
    {
        $query = Transaction::with(['user', 'card'])->latest();

        if ($request->filled('dari')) {
            $query->whereDate('created_at', '>=', $request->dari);
        }
        if ($request->filled('sampai')) {
            $query->whereDate('created_at', '<=', $request->sampai);
        }

        $transactions = $query->get();

        $chart = self::getWeeklyRevenue(9);
        $chartImage = $this->buildChartSvgDataUri($chart['labels'], $chart['data']);

        $html = view('reports.laporan_pdf', [
            'transactions' => $transactions,
            'chart' => $chart,
            'chartImage' => $chartImage,
            'dari' => $request->input('dari'),
            'sampai' => $request->input('sampai'),
        ])->render();

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'margin_top' => 15,
            'margin_bottom' => 15,
            'margin_left' => 15,
            'margin_right' => 15,
        ]);
        $mpdf->WriteHTML($html);

        $filename = 'laporan-penjualan-pokecard-' . now()->format('Y-m-d_His') . '.pdf';

        return response($mpdf->Output($filename, 'S'), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
        ]);
    }

    /**
     * Bikin chart batang sederhana dalam bentuk SVG (murni PHP, tanpa GD/library tambahan),
     * dikembalikan sebagai data URI base64 supaya bisa ditempel via <img> di mPDF.
     * (mPDF tidak menjalankan JavaScript, jadi Chart.js tidak bisa dipakai langsung di PDF.)
     */
    private function buildChartSvgDataUri(array $labels, array $data): string
    {
        $width = 680;
        $height = 300;
        $paddingLeft = 20;
        $paddingRight = 20;
        $paddingTop = 30;
        $paddingBottom = 45;

        $chartWidth = $width - $paddingLeft - $paddingRight;
        $chartHeight = $height - $paddingTop - $paddingBottom;

        $max = max($data ?: [0]) ?: 1;
        $barCount = max(count($data), 1);
        $barGap = 18;
        $barWidth = ($chartWidth - ($barGap * ($barCount - 1))) / $barCount;

        $bars = '';
        foreach ($data as $i => $value) {
            $barHeight = $max > 0 ? ($value / $max) * $chartHeight : 0;
            $x = $paddingLeft + $i * ($barWidth + $barGap);
            $y = $paddingTop + ($chartHeight - $barHeight);

            $bars .= sprintf(
                '<rect x="%.2f" y="%.2f" width="%.2f" height="%.2f" fill="#2d6a4f" rx="4"/>',
                $x, $y, $barWidth, max($barHeight, 1)
            );

            $valueLabel = 'Rp' . number_format($value, 0, ',', '.');
            $bars .= sprintf(
                '<text x="%.2f" y="%.2f" font-family="Helvetica" font-size="10" text-anchor="middle" fill="#1b4332">%s</text>',
                $x + $barWidth / 2, max($y - 6, 12), $valueLabel
            );

            $label = $labels[$i] ?? '';
            $bars .= sprintf(
                '<text x="%.2f" y="%.2f" font-family="Helvetica" font-size="11" text-anchor="middle" fill="#6c757d">%s</text>',
                $x + $barWidth / 2, $height - $paddingBottom + 20, htmlspecialchars($label)
            );
        }

        $axisY = $paddingTop + $chartHeight;
        $bars .= sprintf(
            '<line x1="%d" y1="%.2f" x2="%d" y2="%.2f" stroke="#cbd5e1" stroke-width="1"/>',
            $paddingLeft, $axisY, $width - $paddingRight, $axisY
        );

        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="{$width}" height="{$height}" viewBox="0 0 {$width} {$height}">
    <rect x="0" y="0" width="{$width}" height="{$height}" fill="#ffffff"/>
    {$bars}
</svg>
SVG;

        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }
}
