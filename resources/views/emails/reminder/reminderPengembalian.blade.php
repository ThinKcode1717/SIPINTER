@component('mail::message')
# Pengingat Pengembalian Buku

Halo {{ $user->name }},

Ini adalah pengingat bahwa Anda harus mengembalikan buku dengan detail berikut:

- **Judul Buku:** {{ $buku->judul }}
- **Tanggal Pengembalian:** {{ $tanggal_Pengembalian }}
- **Denda:** Rp. {{ $denda }},00-

Terima kasih telah menggunakan layanan perpustakaan kami.

catatan : mohon dikembalikan tepat waktu.

Klik tombol di bawah ini untuk mendapatkan alamat perpustakaan **Pengadilan Militer Tinggi 3 Surabaya** :

@component('mail::button', ['url' => 'https://goo.gl/maps/jeZSQSU3QupwT62K8'])
Dapatkan Alamat
@endcomponent

Terima kasih,<br>
{{ config('app.name') }}
@endcomponent
