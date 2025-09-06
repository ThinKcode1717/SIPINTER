@extends('layouts.master')

@section('sidebar')
@include('part.sidebar')
@endsection

@section('topbar')
@include('part.topbar')
@endsection

@section('judul')
<h1 class="text-success">Form Pengembalian Buku</h1>
@endsection

@section('content')

@if (Auth::user()->isAdmin == 1)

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
                    </tr>
                </thead>
                <tbody>
                    @forelse ($peminjaman as $item )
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

<div class="card">

    <div class="card-body">

        <form action="/pengembalian" method="POST">
            @csrf
            <div class="form-group">
                <label for="nama" class="text-dark font-weight-bold">Nama Peminjam</label>
                <select name="users_id" id="" class="form-control">
                    <option value=""></option>
                    @forelse ($peminjam as $item)
                    <option value="{{ ($item->id) }}">{{ $item->user->name}} ( {{ ($item->noIdentitas) }} )</option>
                    @empty
                    tidak ada user
                    @endforelse
                </select>
                <div class="fom-group">
                    <label for="buku" class="text-dark font-weight-bold">Buku yang akan dipinjam</label>
                    <select name="buku_id" id="" class="form-control">
                        <option value=""></option>
                        @forelse ($buku as $item)
                        <option value="{{ $item->id }}">{{ $item->judul}} ( {{ $item->kode_buku }} )</option>
                        @empty
                        tidak ada buku yang tersedia
                        @endforelse
                    </select>
                </div>

                @error('buku_id')
                <div class="alert alert-danger mt-3">{{ $message }}</div>
                @enderror

                <div class="d-flex justify-content-end mt-5">
                    <a href="/pengembalian" class="btn btn-danger">Kembali</a>
                    <button type="submit" class="btn btn-primary mx-1 px-4">Submit</button>
                </div>


        </form>

    </div>
</div>
@endsection
