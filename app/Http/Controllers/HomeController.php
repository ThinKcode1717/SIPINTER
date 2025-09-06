<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Profile;
use App\Models\Kategori;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Foundation\Auth\User;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    public function index()
    {
        $iduser = Auth::id();
        $profile = Profile::where('users_id', $iduser)->first();
        $kategori = Kategori::count();
        $buku = Buku::sum('stock');
        $user = User::where('isAdmin', '0')->count();
        $riwayat_pinjam = Peminjaman::with(['user', 'buku'])->orderBy('updated_at', 'desc')->get();
        $jumlah_riwayat = Peminjaman::count();

        // Ambil data peminjaman yang belum dikembalikan
        $pinjamans = Peminjaman::where('users_id', $iduser)
            ->where('tanggal_pengembalian', null)
            ->get();

        $pinjamanUser = $pinjamans->count(); // Jumlah peminjaman yang belum dikembalikan
        $notifikasi = [];

        foreach ($pinjamans as $peminjaman) {
            $tanggalKembali = Carbon::parse($peminjaman->tanggal_wajib_kembali);
            $tigaHariSebelumPengembalian = Carbon::parse($peminjaman->tanggal_wajib_kembali)->subDays(7);
            $sekarang = Carbon::now();

            
            // Hitung selisih hari
            $selisihHari = $tanggalKembali->diffInDays($sekarang, false);
            
            $totalDenda = 0;
            

            if ($selisihHari > 0) {
                // Menghitung total denda (contoh: Rp. 15.000 per hari)
                $totalDenda = $selisihHari * 15000;
                $notifikasi[] = [
                    'judul' => $peminjaman->buku->judul,
                    'waktu_mundur' => $selisihHari,
                    'denda' => $totalDenda,
                ];
            }

            if ($sekarang->format('Y-m-d') >= $tigaHariSebelumPengembalian->format('Y-m-d')) {
                $notifikasi[] = [
                    'judul' => $peminjaman->buku->judul,
                    'waktu_mundur' => $selisihHari,
                    'denda' => $totalDenda,
                ];
            }
        }

        if (Auth::user()->isAdmin == 1) {
            return view('AdminDashboard', compact('kategori', 'buku', 'user', 'profile', 'riwayat_pinjam', 'jumlah_riwayat'));
        } else {
            return view('AnggotaDashboard', compact('kategori', 'buku', 'profile', 'user', 'pinjamanUser', 'pinjamans','notifikasi'));
        }
    }
}
