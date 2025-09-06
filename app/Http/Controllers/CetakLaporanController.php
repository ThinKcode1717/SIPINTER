<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use \PDF;
use RealRashid\SweetAlert\Facades\Alert;

class CetakLaporanController extends Controller
{

    private function convertImageToBase64()
    {
        $imagePath = public_path('img/logo.png');

        // Check if the image file exists
        if (File::exists($imagePath)) {
            $imageData = base64_encode(File::get($imagePath));
            return 'data:image/png;base64,' . $imageData;
        }

        return null;
    }

    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {
        $riwayat_peminjaman = Peminjaman::with('user', 'buku')->get();

        $base64Image = $this->convertImageToBase64();

        $pdf = PDF::loadView('peminjaman.laporan_pdf', [
            'riwayat_peminjaman' => $riwayat_peminjaman,
            'base64Image' => $base64Image, 
        ]);

        return $pdf->download('laporan_peminjaman.pdf');
    }
    public function reviewPDF(Request $request)
    {
        // Validasi input
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $start_date = $request->start_date;
        $end_date = $request->end_date;

        $iduser = Auth::id();
        $user = User::all()->where('isAdmin', '1');
        $admin = User::findOrFail($iduser); // Menambahkan ini untuk mendapatkan data admin yang sedang login
        $profile = Profile::where('users_id', $iduser)->first();

        // Format tanggal ke dalam bentuk yang sesuai dengan SQL
        $formatted_start_date = date('Y-m-d', strtotime($start_date));
        $formatted_end_date = date('Y-m-d', strtotime($end_date));

        // Ambil data peminjaman dalam kurun waktu tertentu
        $riwayat_peminjaman = Peminjaman::with('user', 'buku')
            ->whereBetween('tanggal_pinjam', [$formatted_start_date, $formatted_end_date])
            ->get();

        return view('peminjaman.laporan_pdf', compact('riwayat_peminjaman', 'admin', 'profile'));
    }


    public function cetakLaporanTanggal(Request $request)
    {
        // Validasi input
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $bulan = [
            '01' => 'Januari',
            '02' => 'Februari',
            '03' => 'Maret',
            '04' => 'April',
            '05' => 'Mei',
            '06' => 'Juni',
            '07' => 'Juli',
            '08' => 'Agustus',
            '09' => 'September',
            '10' => 'Oktober',
            '11' => 'November',
            '12' => 'Desember',
        ];

        $start_date = Carbon::createFromFormat('Y-m-d', $request->start_date);
        $end_date = Carbon::createFromFormat('Y-m-d', $request->end_date);
        $nama_bulan = $bulan[$start_date->format('m')]; // Ambil bulan dari tanggal

        $iduser = Auth::id();
        $admin = User::findOrFail($iduser);
         // Menambahkan ini untuk mendapatkan data admin yang sedang login

        // Ambil data peminjaman dalam kurun waktu tertentu
        $riwayat_peminjaman = Peminjaman::with('user', 'buku')
        ->whereBetween('tanggal_pinjam', [$start_date, $end_date])
            ->get();

        $base64Image = $this->convertImageToBase64();

        // Generate PDF
        $pdf = PDF::loadView('peminjaman.laporan_pdf', [
            'riwayat_peminjaman' => $riwayat_peminjaman,
            'start_date' => $start_date->format('d-m-Y'),
            'end_date' => $end_date->format('d-m-Y'),
            'nama_bulan' => $nama_bulan,
            'admin' => $admin,
            'base64Image' => $base64Image
        ]);

        // Download PDF dengan nama yang sesuai
        $filename = 'laporan_pinjam_waktu_tertentu_:_' . $start_date->format('d-m-Y') . '_to_' . $end_date->format('d-m-Y') . '.pdf';
        return $pdf->download($filename);
    }



    public function cetakLaporanBulan(Request $request)
    {
        $iduser = Auth::id();
        $admin = User::findOrFail($iduser);
        $bulan = $request->input('bulan');

        $bulanIndonesia = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        $nama_bulan = $bulanIndonesia[$bulan];

        $riwayat_peminjaman = Peminjaman::with('user', 'buku')
        ->whereMonth('tanggal_pinjam', $bulan)
            ->get();

        $base64Image = $this->convertImageToBase64();

        $pdf = PDF::loadView('peminjaman.laporan_pdf', [
            'riwayat_peminjaman' => $riwayat_peminjaman,
            'nama_bulan' => $nama_bulan, 
            'laporan_bulan' => $nama_bulan, 
            'admin' => $admin,
            'base64Image' => $base64Image
        ]);

        $filename = 'laporan_pinjam_bulan_' . strtolower($nama_bulan) . '.pdf';
        return $pdf->download($filename);
    }

    public function cetakLaporanMinggu(Request $request)
    {
        $iduser = Auth::id();
        $admin = User::findOrFail($iduser);

        $tanggal_awal = Carbon::now()->startOfWeek();
        $tanggal_akhir = Carbon::now()->endOfWeek();

        $riwayat_peminjaman = Peminjaman::with('user', 'buku')
            ->whereBetween('tanggal_pinjam', [$tanggal_awal, $tanggal_akhir])
            ->get();

        $bulan = [
            'January' => 'Januari',
            'February' => 'Februari',
            'March' => 'Maret',
            'April' => 'April',
            'May' => 'Mei',
            'June' => 'Juni',
            'July' => 'Juli',
            'August' => 'Agustus',
            'September' => 'September',
            'October' => 'Oktober',
            'November' => 'November',
            'December' => 'Desember',
        ];
        $nama_bulan = $bulan[$tanggal_awal->format('F')];

        $periode = $tanggal_awal->format('d') . ' ' . $nama_bulan . ' ' . $tanggal_awal->format('Y') . ' - ' .
            $tanggal_akhir->format('d') . ' ' . $nama_bulan . ' ' . $tanggal_akhir->format('Y');

        $base64Image = $this->convertImageToBase64();

        $pdf = PDF::loadView('peminjaman.laporan_pdf', [
            'riwayat_peminjaman' => $riwayat_peminjaman,
            'periode' => $periode,
            'nama_bulan' => $nama_bulan,
            'admin' => $admin,
            'base64Image' => $base64Image
        ]);

        $filename = 'laporan_pinjam_Mingguan_:_' . strtolower($tanggal_awal->format('d-m-Y')) . '_sampai_' . strtolower($tanggal_akhir->format('d-m-Y')) . '.pdf';
        return $pdf->download($filename);
    }



    /*
    yang dicetak :
    - nama admin
    - tanggal pembuatan laporan
    - tangal buku riwayat yang dilaporkan ( jika menunjukan rentang tanggal , berarti menunjukan 2 tanggal , start - end )
    - data buku
    */
}
