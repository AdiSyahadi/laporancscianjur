<?php

namespace App\Filament\Widgets;

use App\Models\LaporanPerolehan;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DatabaseCountWidget extends BaseWidget
{
    use InteractsWithPageFilters;

    protected function getStats(): array
    {
        $start = $this->filters['created_at'] ?? null;
        $end = $this->filters['updated_at'] ?? null;
        $nama_cs = $this->filters['nama_cs'] ?? null;
        $perolehan_jam = $this->filters['perolehan_jam'] ?? null;
        $tim = $this->filters['tim'] ?? null;
        $program_utama = $this->filters['program_utama'] ?? null;
        $prg_cross_selling = $this->filters['prg_cross_selling'] ?? null;
        $nama_produk = $this->filters['nama_produk'] ?? null;
        $hasil_dari = $this->filters['hasil_dari'] ?? null;
        $zakat = $this->filters['zakat'] ?? null;

        $totalDatabase = LaporanPerolehan::query()
            ->when($start, fn($query) => $query->whereDate('tanggal', '>=', $start))
            ->when($end, fn($query) => $query->whereDate('tanggal', '<=', $end))
            ->when($nama_cs, function ($query) use ($nama_cs) {
                return $query->where('nama_cs', $nama_cs);
            })
            ->when($perolehan_jam, function ($query) use ($perolehan_jam) {
                return $query->where('perolehan_jam', $perolehan_jam);
            })
            ->when($tim, function ($query) use ($tim) {
                return $query->where('tim', $tim);
            })
            ->when($program_utama, function ($query) use ($program_utama) {
                return $query->where('program', $program_utama);
            })
            ->when($prg_cross_selling, function ($query) use ($prg_cross_selling) {
                return $query->where('prg_cross_selling', $prg_cross_selling);
            })
            ->when($nama_produk, function ($query) use ($nama_produk) {
                return $query->where('nama_produk', $nama_produk);
            })
            ->when($hasil_dari, function ($query) use ($hasil_dari) {
                return $query->where('hasil_dari', $hasil_dari);
            })
            ->when($zakat, function ($query) use ($zakat) {
                return $query->where('zakat', $zakat);
            })
            ->sum('jml_database');

        return [
            Stat::make('Total Database Digunakan', number_format($totalDatabase, 0, ',', '.'))
                ->description('Jumlah database yang telah digunakan')
                ->descriptionIcon('heroicon-m-circle-stack')
                ->color('info'),
        ];
    }
}