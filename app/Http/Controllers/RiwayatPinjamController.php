<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\User;
use App\Models\Profile;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Mail\notifReminderPengembalian;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use RealRashid\SweetAlert\Facades\Alert;


class RiwayatPinjamController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $iduser = Auth::id();
        $profile = Profile::where('users_id',$iduser)->first();
        $peminjam = Peminjaman::with(['user','buku'])->orderBy('updated_at','desc')->get();
        $pinjamanUser = Peminjaman::where('users_id',$iduser)->get();
        return view('peminjaman.tampil',['profile'=>$profile,'peminjam'=>$peminjam,'pinjamanUser'=>$pinjamanUser,'idUser'=>$iduser]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $iduser = Auth::id();
        $profile = Profile::where('users_id',$iduser)->first();
        $buku = Buku::where('status','In Stock')->get();
        $user = User::all();

        if(Auth::user()->isAdmin == 1){
            $peminjam = Profile::where('users_id','>','1')->get();
        }
        else {
            $peminjam = $profile;
        }



        return view('peminjaman.tambah',['profile'=>$profile,'users'=>$user,'buku'=>$buku, 'peminjam'=>$peminjam]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate(
            [
                'users_id' => 'required',
                'buku_id' => 'required'
            ],
            [
                'users_id.required' => 'Harap Masukan Nama Peminjam',
                'buku_id.required' => 'Masukan Buku yang akan dipinjam'
            ]
        );
        $tanggal_pinjam = Carbon::now()->toDateString();
        $tanggal_wajib_kembali = Carbon::now()->addDay(7)->toDateString();

        $buku = Buku::findOrFail($request->buku_id);

        $count = Peminjaman::where('users_id', $request->users_id)->where('tanggal_pengembalian', null)->count();

        if ($count >= 3) {
            Alert::warning('Gagal', 'User telah mencapai limit untuk meminjam buku');
            return redirect('/peminjaman/create');
        } else {
            try {
                DB::beginTransaction();

                // Menghitung denda hanya jika melewati tanggal pengembalian
                $tanggal_kembali = Carbon::parse($tanggal_wajib_kembali);
                $sekarang = Carbon::now();
                $selisih_hari = $tanggal_kembali->diffInDays($sekarang, false);
                $tarif_denda_per_hari = 15000;
                $total_denda = max(0, $selisih_hari) * $tarif_denda_per_hari;

                // Proses insert tabel riwayat_pinjam
                Peminjaman::create([
                    'users_id' => $request->users_id,
                    'buku_id' => $request->buku_id,
                    'tanggal_pinjam' => $tanggal_pinjam,
                    'tanggal_wajib_kembali' => $tanggal_wajib_kembali,
                    'denda' => $total_denda, // Memasukkan nilai denda
                ]);

                

                // Proses update tabel buku
                $buku->stock--;

                if ($buku->stock == 0) {
                    $buku->status = 'Out of Stock';
                }

                $buku->save();
                DB::commit();

                Alert::success('Berhasil', 'Berhasil Meminjam Buku');
                return redirect('/peminjaman');
            } catch (\Throwable $th) {
                DB::rollback();
                throw $th;
            }
        }
    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit()
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
