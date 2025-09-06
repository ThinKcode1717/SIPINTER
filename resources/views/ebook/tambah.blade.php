@extends('layouts.master')

@section('sidebar')
@include('part.sidebar')
@endsection

@section('topbar')
@include('part.topbar')
@endsection

@section('judul')
<h3 class="text-success">Tambah ebook</h3>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush


@section('content')
<div class="card mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-dark">Form Tambah ebook</h6>
    </div>
    <div class="card-body">
        <form action="/ebook" method="post" enctype="multipart/form-data">
            @csrf
            <div class="form-group mb-3">
                <label for="Judul" class="text-dark font-weight-bold"> Judul ebook</label>
                <input type="text" name="judul" class="form-control" value="{{ old('judul') }}">
            </div>

            @error('judul')
            <div class="alert alert-danger">{{ $message }}</div>
            @enderror

            <div class="form-group mb-3">
                <label for="kategori" class="text-dark font-weight-bold">Kategori</label>
                <select class="form-control" name="kategori_ebook[]" id="multiselect" multiple="multiple">
                    @forelse ($kategori as $item)
                    <option value="{{ $item->id }}">{{ $item->nama }}</option>
                    @empty
                    tidak ada kategori
                    @endforelse

                </select>
            </div>

            @error('kategori')
            <div class="alert alert-danger">{{ $message }}</div>
            @enderror

            <div class="form-group mb-3">
                <label for="pengarang" class="text-dark font-weight-bold">Pengarang</label>
                <input type="text" name="pengarang" class="form-control" value="{{ old('pengarang') }}">
            </div>

            @error('pengarang')
            <div class="alert alert-danger">{{ $message }}</div>
            @enderror

            <div class="form-group mb-3">
                <label for="penerbit" class="text-dark font-weight-bold">Penerbit</label>
                <input type="text" name="penerbit" class="form-control" value="{{ old('penerbit') }}">
            </div>

            @error('penerbit')
            <div class="alert alert-danger">{{ $message }}</div>
            @enderror

            <div class="form-group mb-3">
                <label for="tahun_terbit" class="text-dark font-weight-bold">Tahun Terbit</label>
                <input type="number" name="tahun_terbit" value="{{ old('tahun_terbit') }}" class="form-control">
            </div>

            @error('tahun_terbit')
            <div class="alert alert-danger">{{ $message }}</div>
            @enderror

            <div class="form-group">
                <label for="gambar" class="text-dark font-weight-bold">Tambah Sampul ebook <span> ( Boleh Dikosongi ) </span></label>
                <div class="custom-file">
                    <input type="file" name="gambar" id="gambar" value="{{ old('gambar') }}">
                </div>
            </div>

            @error('gambar')
            <div class="alert alert-danger">{{ $message }}</div>
            @enderror
            
            <div class="form-group">
                <label for="file" class="text-dark font-weight-bold">Upload File</label>
                <div class="custom-file">
                    <input type="file" name="file" id="file" value="{{ old('file') }}">
                </div>
            </div>

            @error('file')
            <div class="alert alert-danger">{{ $message }}</div>
            @enderror

            <div class="d-flex justify-content-end">
                <a href="/ebook" class="btn btn-danger">Kembali</a>
                <button type="submit" class="btn btn-primary mx-1 px-4">Submit</button>
            </div>
        </form>
    </div>
</div>

<script>
    $('#multiselect').select2({
        allowClear: true
    });
</script>
@endsection