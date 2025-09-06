<!DOCTYPE html>
<html>

<head>
	<title>Laporan Peminjaman</title>
</head>
<style>
	body {
		font-family: Arial, Helvetica, sans-serif;
	}

	.identitas {
		margin-left: 1rem;
		margin-bottom: 1rem;
		line-height: 1.2rem;
	}

	.identitas .label {
		padding-right: 20px;
		font-weight: bold;
	}

	.tabel table,
	.tabel th,
	.tabel td {
		border-collapse: collapse;
		border: 2px solid black;
		padding: 5px;
		font-size: smaller;
		text-align: center;
	}

	.header table td img {
		width: 80%;
	}

	.header tr .logo {
		width: 20%;
		text-align: center;
	}

	.header .info {
		text-align: center;
		width: 80%;
		align-items: center;
	}

	.header .info h2 {
		font-size: 1.8rem;
	}

	.header .info p {
		font-size: x-small;
	}

	.header table {
		border-bottom: 0.25rem double black;
		padding: 0.2rem;
	}

	.main-content .title {
		text-align: center;
		margin: 1.5rem auto;
	}

	.TandaTangan {
		margin-top: 2rem;
		margin-right: 2rem;
		float: right;
		clear: both;
		text-align: center;
	}
</style>

<body>
	<div class="container">
		<div class="header">
			<table width="100%">
				<tr>
					<td class="logo">
						<img src="{{ $base64Image }}" alt="Logo">
					</td>
					<td class="info">
						<h2>Pengadilan Militer Tinggi 3 Surabaya</h2>
						<p>JL.Raya Ir.H.Juanda No. 87 Kec. Gedangan, Kabupaten Sidorajo, Jawa Timur 61254</p>
						<p>Website : dilmilti3-surabaya.go.id | Email : milti.surabaya@dilmil.org</p>
					</td>
				</tr>
			</table>
		</div>
		<div class="main-content">
			<div class="title">
				@if(isset($laporan_bulan))
				<h2>Laporan Peminjaman Bulanan</h2>
				@elseif(isset($periode))
				<h2>Laporan Peminjaman Mingguan</h2>
				@else
				<h2>Laporan Peminjaman</h2>
				@endif
			</div>

			<div class="identitas">
				<table>
					<tbody>
						<tr>
							<td class="label">Nama</td>
							<td>: {{ $admin->name }}</td>
						</tr>
						<tr>
							<td class="label">Tanggal Cetak</td>
							<td>: {{ date('d') }} {{ $nama_bulan }} {{ date('Y') }}</td>
						</tr>

						@isset($laporan_bulan)
						<tr>
							<td class="label">Laporan Bulan</td>
							<td>: {{ $laporan_bulan }}</td>
						</tr>
						@endisset

						@isset($start_date)
						<tr>
							<td class="label">Dari Tanggal</td>
							<td>: {{ $start_date }} sampai {{ $end_date }}</td>
						</tr>
						@endisset

						@isset($periode)
						<tr>
							<td class="label">Tanggal</td>
							<td>: {{ $periode }}</td>
						</tr>
						@endisset

					</tbody>
				</table>
			</div>
			<div class="tabel">
				<table>
					<thead>
						<tr>
							<th>No</th>
							<th>Nama</th>
							<th>Judul Buku</th>
							<th>Kode Buku</th>
							<th>Nomor Identitas</th>
							<th>Tanggal Pinjam</th>
							<th>Tanggal Wajib Pengembalian</th>
							<th>Tanggal Pengembalian</th>
						</tr>
					</thead>
					<tbody>
						@forelse ($riwayat_peminjaman as $item )
						<tr>
							<th>{{ $loop->iteration }}</th>
							<td>{{ $item->user->name }}</td>
							<td>{{ $item->buku->judul }}</td>
							<td>{{ $item->buku->kode_buku }}</td>
							<td>{{ $item->user->profile->noIdentitas }}</td>
							<td>{{ $item->tanggal_pinjam }}</td>
							<td>{{ $item->tanggal_wajib_kembali }}</td>
							@isset($item->tanggal_pengembalian)
							<td>{{ $item->tanggal_pengembalian }}</td>
							@else
							<td>Belum Dikembalikan</td>
							@endisset
						</tr>
						@empty
						<tr>
							<td colspan="8">
								<center>Tidak ada data</center>
							</td>
						</tr>
						@endforelse
					</tbody>
				</table>
			</div>

			<div class="TandaTangan">

				<p>Surabaya, {{ date('d') }} {{ $nama_bulan }} {{ date('Y') }}</p>
				<br><br><br>
				<p>{{ $admin->name }}</p>

			</div>
		</div>

	</div>

</body>

</html>