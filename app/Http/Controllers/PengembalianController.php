<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Buku;
use App\Models\User;
use App\Models\Profile;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class PengembalianController extends Controller
{
    public function index()
    {
        $iduser = Auth::id();
        $profile = Profile::where('users_id', $iduser)->first();
        $buku = Buku::all();
        $user = User::all();
        $peminjaman = Peminjaman::with(['user', 'buku'])->orderBy('updated_at', 'desc')->get();
        $pinjamanUser = Peminjaman::where('users_id', $iduser)->get();
        $peminjam = Profile::where('users_id', '>', '1')->get();

        return view('pengembalian.pengembalian', ['profile' => $profile, 'users' => $user, 'buku' => $buku, 'peminjam' => $peminjam, 'peminjaman' => $peminjaman, 'pinjamanUser' => $pinjamanUser]);
    }

    public function pengembalian(Request $request)
    {
        $pinjaman = Peminjaman::where('users_id', $request->users_id)
            ->where('buku_id', $request->buku_id)
            ->where('tanggal_pengembalian', null);

        $dataPinjaman = $pinjaman->first();

        // Tambahkan penanganan jika $dataPinjaman tidak ditemukan
        if (!$dataPinjaman) {
            Alert::warning('Gagal', 'Buku yang dipinjam salah atau tidak ada');
            return redirect('/pengembalian');
        }

        try {
            DB::beginTransaction();

            // Hitung denda hanya jika melewati tanggal pengembalian
            $dataPinjaman->denda = $this->hitungDenda($dataPinjaman->tanggal_wajib_kembali);

            // Set tanggal pengembalian
            $dataPinjaman->tanggal_pengembalian = Carbon::now()->toDateString();
            $dataPinjaman->save();

            // Update status buku
            $buku = Buku::findOrFail($request->buku_id);
            $buku->stock++;
            $buku->status = 'In Stock';
            $buku->save();

            DB::commit();

            // Log data peminjaman for debugging
            info('Data Peminjaman:', ['data' => $dataPinjaman->toArray()]);

            Alert::success('Berhasil', 'Berhasil Mengembalikan Buku');
            return redirect('/peminjaman');
        } catch (\Throwable $th) {
            DB::rollback();

            // Log the error message for debugging
            info('Error:', ['message' => $th->getMessage()]);

            Alert::error('Gagal', 'Terjadi kesalahan saat mengembalikan buku');
            return redirect('/pengembalian');
        }
    }



    private function hitungDenda($tanggalWajibKembali)
    {
        $tanggalKembali = Carbon::parse($tanggalWajibKembali);
        $sekarang = Carbon::now();

        // Hitung selisih hari
        $selisihHari = $tanggalKembali->diffInDays($sekarang, false);

        // Hitung denda (misalnya, Rp. 15.000 per hari)
        $tarifDendaPerHari = 15000;
        $totalDenda = max(0, $selisihHari) * $tarifDendaPerHari;

        return $totalDenda;
    }
}
