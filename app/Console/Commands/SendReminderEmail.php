<?php

namespace App\Console\Commands;

use App\Mail\notifReminderPengembalian;
use Illuminate\Console\Command;
use Carbon\Carbon;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Log;

class SendReminderEmail extends Command
{
    protected $signature = 'reminder:email';
    protected $description = 'Send email reminders before book return date';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $today = Carbon::now();

        // Mendapatkan tanggal 3 hari ke depan
        $reminderDate = $today->addDays(3)->toDateString();

        // Mendapatkan data peminjaman yang jatuh tempo 3 hari ke depan
        $peminjaman = Peminjaman::where('tanggal_wajib_kembali', $reminderDate)->get();

        foreach ($peminjaman as $peminjam) {
            $user = $peminjam->user;
            $buku = $peminjam->buku;
            $denda = $peminjam->denda ?? 0;
            $tanggal_Pengembalian = $peminjam->tanggal_wajib_kembali;

            // Pastikan user memiliki alamat email yang valid
            if ($user->email) {
                \Mail::to($user->email)->send(new notifReminderPengembalian($user, $buku, $denda, $tanggal_Pengembalian));

                // Gunakan Log untuk mencatat pesan ke log
                Log::info("Email reminder dikirim ke {$user->email}");
            }
        }
    }
}
