@extends('layouts.master')

@section('sidebar')
@include('part.sidebar')
@endsection

@section('topbar')
@include('part.topbar')
@endsection

@section('judul')
<h2 class="text-success ml-2">Daftar Riwayat Peminjaman</h2>
@endsection


@push('styles')
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs4/dt-1.12.1/date-1.1.2/fc-4.1.0/r-2.3.0/sc-2.0.7/datatables.min.css" />
@endpush


@push('scripts')
<script src="{{ '/template/vendor/datatables/jquery.dataTables.min.js' }}"></script>
<script src="{{ '/template/vendor/datatables/dataTables.bootstrap4.min.js' }}"></script>

<!-- Page level custom scripts -->
<script>
    $(document).ready(function() {
        $('#dataTable').DataTable(); // ID From dataTable
        $('#dataTableHover').DataTable(); // ID From dataTable with Hover
    });
</script>
@endpush

@section('content')
@if (Auth::user()->isAdmin == 1)
<div class="container" style="margin-left: -0.8em;">
    <a href="/peminjaman/create" class="btn btn-info mb-3 "><i class="fa-solid fa-plus"></i> Tambah</a>

    <!-- Example single danger button -->
    <div class="btn-group mb-3">
        <button type="button" class="btn btn-danger dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
            <i class="fa-solid fa-print"></i> Cetak Laporan
        </button>
        <div class="dropdown-menu p-1">
            <button type="button" class="btn btn-sm btn-danger btn-block" data-toggle="modal" data-target="#cetakBulanan">
                Cetak Bulanan
            </button>
            <form action="{{ route('cetak.dariMinggu') }}" method="post">
                @csrf
                <button type="submit" class="btn btn-sm btn-danger btn-block">Cetak Mingguan</button>
            </form>
            <!-- Button trigger modal -->
            <div class="dropdown-divider"></div>
            <button type="button" class="btn btn-sm btn-danger btn-block" data-toggle="modal" data-target="#cetakTanggal">
                Cetak Sesuai Tanggal
            </button>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="cetakBulanan" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="{{ route('cetak.dariBulan') }}" method="post">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Cetak Laporan Bulanan</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <label for="bulan">Pilih Bulan:</label>
                        <select name="bulan" id="bulan">
                            <option value="1">Januari</option>
                            <option value="2">Februari</option>
                            <option value="3">Maret</option>
                            <option value="4">April</option>
                            <option value="5">Mei</option>
                            <option value="6">Juni</option>
                            <option value="7">Juli</option>
                            <option value="8">Agustus</option>
                            <option value="9">September</option>
                            <option value="10">Oktober</option>
                            <option value="11">November</option>
                            <option value="12">Desember</option>
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Cetak PDF</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="cetakTanggal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="{{ route('cetak.dariTanggal') }}" method="post">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Report PDF by date</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="start_date" class="col-form-label">Dari Tanggal :</label>
                            <input type="date" class="form-control" id="start_date" name="start_date" required>
                            <br>
                            <label for="end_date">Sampai Tanggal :</label>
                            <input type="date" class="form-control" id="end_date" name="end_date" required>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Cetak PDF</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


</div>
<div class="col-lg-auto">
    <div class="card mb-4">
        <div class="table-responsive p-3">
            <table class="table align-items-center justify-content-center table-flush table-hover" id="dataTableHover" style="font-size: .7rem">
                <thead class="thead-light">
                    <tr>
                        <th scope="col">No.</th>
                        <th scope="col">Nama</th>
                        <th scope="col">Judul Buku</th>
                        <th scope="col">Kode Buku</th>
                        <th scope="col">Tanggal Pinjam</th>
                        <th scope="col">Tanggal Wajib Pengembalian</th>
                        <th scope="col">Tanggal Pengembalian</th>
                        <th scope="col">Denda</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($peminjam as $item )
                    <tr>
                        <th scope="row">{{ $loop->iteration }}</th>
                        <td>{{ $item->user->name }}</td>
                        <td>{{ $item->buku->judul }}</td>
                        <td>{{ $item->buku->kode_buku }}</td>
                        <td>{{ $item->tanggal_pinjam }}</td>
                        <td>{{ $item->tanggal_wajib_kembali }}</td>
                        @isset($item->tanggal_pengembalian)
                        <td>{{ $item->tanggal_pengembalian }}</td>
                        @else
                        <td>Belum Dikembalikan</td>
                        @endisset
                        <td>{{ $item->denda }}</td>
                    </tr>
                    @empty

                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

@if(Auth::user()->isAdmin == 0)
<div class="col-lg-auto">
    <div class="card mb-4">
        <div class="table-responsive p-3">
            <table class="table align-items-center justify-content-center table-flush table-hover" id="dataTableHover" style="font-size: .7rem">
                <thead class="thead-light">
                    <tr class="">
                        <th scope="col">No.</th>
                        <th scope="col">Nama</th>
                        <th scope="col">Judul Buku</th>
                        <th scope="col">Kode Buku</th>
                        <th scope="col">Tanggal Pinjam</th>
                        <th scope="col">Tanggal Wajib Pengembalian</th>
                        <th scope="col">Tanggal Pengembalian</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pinjamanUser as $item )
                    <tr>
                        <th>{{ $loop->iteration }}</th>
                        <td>{{ $item->user->name }}</td>
                        <td>{{ $item->buku->judul }}</td>
                        <td>{{ $item->buku->kode_buku }}</td>
                        <td>{{ $item->tanggal_pinjam }}</td>
                        <td>{{ $item->tanggal_wajib_kembali }}</td>
                        @if( $item->tanggal_pengembalian === null)
                        <td>Buku Belum Dikembalikan</td>
                        @else
                        <td>{{ $item->tanggal_pengembalian }}</td>
                        @endif
                    </tr>
                    @empty

                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

@endsection