@extends('layouts.master')

@section('sidebar')
@include('part.sidebar')
@endsection

@section('topbar')
@include('part.topbar')
@endsection

@section('judul')
<h1 class="text-primary">Edit ebook</h1>
@endsection

@section('content')
<div class="card mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Form Edit ebook</h6>
    </div>
    <div class="card-body">
        <form action="/ebook/{{ $ebook->id }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('put')
            <div class="form-group mb-3">
                <label for="judul" class="text-primary font-weight-bold"> Judul ebook</label>
                <input type="text" name="judul" class="form-control" value="{{ old('judul', $ebook->judul) }}">
            </div>

            @error('judul')
            <div class="alert alert-danger">{{ $message }}</div>
            @enderror

            <div class="form-group mb-3">
                <label for="kode_ebook" class="text-primary font-weight-bold"> Kode ebook</label>
                <input type="text" name="kode_ebook" class="form-control" value="{{ old('kode_ebook',$ebook->kode_ebook) }}">
            </div>

            @error('kode_ebook')
            <div class="alert alert-danger">{{ $message }}</div>
            @enderror

            <div class="form-group mb-3">
                <label for="kategori" class="text-primary font-weight-bold">Kategori</label>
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
                <label for="pengarang" class="text-primary font-weight-bold">Pengarang</label>
                <input type="text" name="pengarang" class="form-control" value="{{ old('pengarang', $ebook->pengarang) }}">
            </div>

            @error('pengarang')
            <div class="alert alert-danger">{{ $message }}</div>
            @enderror

            <div class="form-group mb-3">
                <label for="penerbit" class="text-primary font-weight-bold">Penerbit</label>
                <input type="text" name="penerbit" class="form-control" value="{{ old('penerbit', $ebook->penerbit) }}">
            </div>

            @error('penerbit')
            <div class="alert alert-danger">{{ $message }}</div>
            @enderror

            <div class="form-group mb-3">
                <label for="tahun_terbit" class="text-primary font-weight-bold">Tahun Terbit</label>
                <input type="text" name="tahun_terbit" value="{{ old('tahun_terbit', $ebook->tahun_terbit) }}" class="form-control">
            </div>

            @error('tahun_terbit')
            <div class="alert alert-danger">{{ $message }}</div>
            @enderror

            <div class="form-group mb-3">
                <label for="penempatan" class="text-primary font-weight-bold">Letak</label>
                <input type="text" name="penempatan" value="{{ old('penempatan', $ebook->penempatan) }}" class="form-control">
            </div>

            @error('penempatan')
            <div class="alert alert-danger">{{ $message }}</div>
            @enderror

            <div class="form-group mb-3">
                <label for="deskripsi" class="text-primary font-weight-bold">Deskripsi</label>
                <textarea class="form-control" name="deskripsi" rows="2">{{ old('deskripsi', $ebook->deskripsi) }}</textarea>
            </div>

            @error('deskripsi')
            <div class="alert alert-danger">{{ $message }}</div>
            @enderror

            <div class="form-group">
                <label for="gambar" class="text-md text-primary font-weight-bold">Tambah Sampul ebook</label>
                <div class="custom-file">
                    <input type="file" name="gambar" id="gambar" value="{{ old('gambar') }}">{{ old('gambar') }}
                </div>
            </div>

            @error('gambar')
            <div class="alert alert-danger">{{ $message }}</div>
            @enderror
            <div class="d-flex justify-content-end">
                <a href="/ebook" class="btn btn-danger mx-2">Kembali</a>
                <button type="submit" class="btn btn-primary px-3">Simpan</button>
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