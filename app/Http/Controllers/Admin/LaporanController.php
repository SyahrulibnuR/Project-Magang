<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function __invoke(Request $request): View
    {
        $request->validate([
            'mulai' => ['nullable', 'date_format:Y-m-d'],
            'akhir' => ['nullable', 'date_format:Y-m-d', $request->filled('mulai') ? 'after_or_equal:mulai' : ''],
        ], [
            'akhir.after_or_equal' => 'Tanggal akhir tidak boleh sebelum tanggal mulai.',
            '*.date_format' => 'Masukkan tanggal yang valid.',
        ]);

        $start = $request->date('mulai');
        $end = $request->date('akhir');
        $rows = Pengaduan::query()
            ->when($start, fn ($query) => $query->where('created_at', '>=', $start->startOfDay()))
            ->when($end, fn ($query) => $query->where('created_at', '<', $end->copy()->addDay()->startOfDay()))
            ->selectRaw('category, status, COUNT(*) as jumlah')
            ->groupBy('category', 'status')
            ->orderBy('category')
            ->get();

        $statuses = collect(['Baru', 'Diproses', 'Selesai', 'Ditutup'])->merge($rows->pluck('status'))->unique();
        $totals = $rows->groupBy('status')->map->sum('jumlah');
        $categories = $rows->groupBy('category')->map->pluck('jumlah', 'status')->sortByDesc->sum();

        return view('admin.laporan', compact('start', 'end', 'statuses', 'totals', 'categories'));
    }
}
