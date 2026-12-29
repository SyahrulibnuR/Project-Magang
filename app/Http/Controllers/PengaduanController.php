<?php

namespace App\Http\Controllers;

use App\Models\Lampiran;
use App\Models\Pengaduan;
use App\Services\BeritaSuaraMerdekaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PengaduanController extends Controller
{
    // Batas ukuran per jenis file (dalam KB)
    private const BATAS = [
        'jpg' => 5120, 'jpeg' => 5120, 'png' => 5120,
        'pdf' => 10240, 'docx' => 10240,
        'mp4' => 51200,
    ];
    // Dashboard User
   public function dashboard(BeritaSuaraMerdekaService $beritaService)
    {
        $userId = auth()->id();

        $totalPengaduan = Pengaduan::where('user_id', $userId)->count();

        $pengaduanBaru = Pengaduan::where('user_id', $userId)
            ->where('status', 'Baru')
            ->count();

        $pengaduanDiproses = Pengaduan::where('user_id', $userId)
            ->where('status', 'Diproses')
            ->count();

        $pengaduanSelesai = Pengaduan::where('user_id', $userId)
            ->where('status', 'Selesai')
            ->count();

        $latestPengaduan = Pengaduan::where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();
        // Mengambil berita Suara Merdeka
$berita = $beritaService->ambilBerita();

// Mengambil 5 notifikasi terbaru milik User
$notifications = auth()->user()
    ->notifications()
    ->latest()
    ->take(5)
    ->get();

// Menghitung notifikasi yang belum dibaca
$unreadNotificationsCount = auth()->user()
    ->unreadNotifications()
    ->count();

       return view('dashboard', compact(
    'totalPengaduan',
    'pengaduanBaru',
    'pengaduanDiproses',
    'pengaduanSelesai',
    'latestPengaduan',
    'berita',
    'notifications',
    'unreadNotificationsCount'
));
    }

    // Menampilkan form pengaduan
    public function create()
    {
        return view('pengaduan.create');
    }

    // Menyimpan pengaduan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|in:Berlangganan E-Paper,Pembayaran,Akses Akun,Layanan,Lainnya',
            'description' => 'required|string|min:10|max:5000',
            'lampiran' => 'nullable|array|max:5',
            'lampiran.*' => 'file|mimes:jpg,jpeg,png,pdf,docx,mp4|max:51200',
        ], [
            'lampiran.max' => 'Maksimal 5 file lampiran.',
            'lampiran.*.mimes' => 'Format file harus JPG, PNG, PDF, DOCX, atau MP4.',
            'lampiran.*.max' => 'Ukuran file terlalu besar.',
        ]);

        // Cek batas ukuran sesuai jenis file
        foreach ($request->file('lampiran', []) as $i => $file) {
            $ext = strtolower($file->getClientOriginalExtension());
            $batasKb = self::BATAS[$ext] ?? 0;

            if ($file->getSize() > $batasKb * 1024) {
                throw ValidationException::withMessages([
                    "lampiran.$i" => $file->getClientOriginalName()
                        . ' melebihi batas ' . ($batasKb / 1024) . ' MB.',
                ]);
            }
        }

        do {
            $ticketNumber = 'SMC-' . now()->format('Ymd') . '-' .
                strtoupper(Str::random(6));
        } while (
            Pengaduan::where('ticket_number', $ticketNumber)->exists()
        );

        DB::transaction(function () use ($request, $validated, $ticketNumber) {
            $pengaduan = Pengaduan::create([
                'ticket_number' => $ticketNumber,
                'user_id' => auth()->id(),
                'title' => $validated['title'],
                'category' => $validated['category'],
                'description' => $validated['description'],
                'status' => 'Baru',
            ]);

            foreach ($request->file('lampiran', []) as $file) {
                $path = $file->store("lampiran/{$pengaduan->id}", 'local');

                $pengaduan->lampiran()->create([
                    'nama_asli' => $file->getClientOriginalName(),
                    'path_file' => $path,
                    'tipe_mime' => $file->getMimeType(),
                    'ukuran' => $file->getSize(),
                ]);
            }
        });
        return redirect()
            ->route('pengaduan.show', $ticketNumber)
            ->with('success', 'Pengaduan berhasil dikirim!');
    }

    // Menampilkan riwayat pengaduan User
    public function index(Request $request)
    {
        $keyword = trim($request->query('kode', ''));

        $query = Pengaduan::where('user_id', auth()->id());

        if ($keyword !== '') {
            $query->where(
                'ticket_number',
                'like',
                '%' . $keyword . '%'
            );
        }

        $pengaduans = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('pengaduan.index', compact(
            'pengaduans',
            'keyword'
        ));
    }

    // Menampilkan detail pengaduan berdasarkan nomor tiket
    public function show($ticketNumber)
    {
        $pengaduan = Pengaduan::where('user_id', auth()->id())
            ->where('ticket_number', $ticketNumber)
            ->firstOrFail();

        return view('pengaduan.show', compact('pengaduan'));
    }

    // Menelusuri pengaduan berdasarkan kode tiket
    public function telusuri(Request $request)
    {
        $kode = trim($request->query('kode_pengaduan', ''));

        $pengaduan = null;
        $sudahMencari = $request->has('kode_pengaduan');

        if ($sudahMencari && $kode !== '') {
            $pengaduan = Pengaduan::with('lampiran')
                ->where('ticket_number', $kode)
                ->where('user_id', auth()->id())
                ->first();
        }

        return view('pengaduan.telusuri', compact(
            'kode',
            'pengaduan',
            'sudahMencari'
        ));
    }

    // Menampilkan / mengunduh lampiran (hanya pemilik atau petugas)
    public function lampiran(Lampiran $lampiran)
    {
        $user = auth()->user();

        $boleh = $lampiran->pengaduan->user_id === $user->id
            || in_array($user->role ?? null, ['admin', 'petugas']);

        abort_unless($boleh, 403);

        $disk = Storage::disk('local');
        abort_unless($disk->exists($lampiran->path_file), 404);

        return response()->file($disk->path($lampiran->path_file), [
            'Content-Type' => $lampiran->tipe_mime,
            'Content-Disposition' => 'inline; filename="' . addslashes($lampiran->nama_asli) . '"',
        ]);
    }
}