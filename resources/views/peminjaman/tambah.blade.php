@extends('layouts.master')

@section('sidebar')
@include('part.sidebar')
@endsection

@section('topbar')
@include('part.topbar')
@endsection

@section('judul')
<h1 class="text-success">Form Peminjaman Buku</h1>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <form action="/peminjaman" method="POST">
            @csrf
            <div class="form-group">
                <label for="nama" class="text-dark font-weight-bold">Nama Peminjam</label>
                <select name="users_id" id="users_id" class="form-control">
                    <option value=""></option>
                    @forelse ($peminjam as $item)
                    <option value="{{ $item->id }}" {{ old('users_id') == $item->id ? 'selected' : '' }}>{{ $item->user->name }} ({{$item->users_id}}) ({{ $item->noIdentitas }})</option>
                    @empty
                    <option value="">Tidak ada user</option>
                    @endforelse
                </select>
            </div>
            <div class="form-group">
                <label for="buku" class="text-dark font-weight-bold">Buku yang dipinjam</label>
                <select name="buku_id" id="buku_id" class="form-control">
                    <option value=""></option>
                    @forelse ($buku as $item)
                    <option value="{{ $item->id }}">{{ $item->judul }} ({{ $item->id }}) - {{ $item->status }}</option>
                    @empty
                    <option value="">Tidak ada buku yang tersedia</option>
                    @endforelse
                </select>
            </div>
            @error('buku_id')
            <div class="alert alert-danger mt-3">{{ $message }}</div>
            @enderror

            <div class="d-flex justify-content-end mt-5">
                <a href="/peminjaman" class="btn btn-danger">Kembali</a>
                <button type="submit" class="btn btn-primary mx-1 px-4">Submit</button>
            </div>
        </form>
    </div>
</div>
@endsection