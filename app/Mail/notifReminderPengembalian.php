<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class notifReminderPengembalian extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $buku;
    public $denda;
    public $tanggal_Pengembalian;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($user, $buku, $denda, $tanggal_Pengembalian)
    {
        $this->user = $user;
        $this->buku = $buku;
        $this->denda = $denda;
        $this->tanggal_Pengembalian = $tanggal_Pengembalian;
    }


    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->markdown('emails.reminder.reminderPengembalian')
        ->with([
            'user' => $this->user,
            'buku' => $this->buku,
            'denda' => $this->denda,
            'tanggal_Pengembalian' => $this->tanggal_Pengembalian,
        ]);
    }
}
