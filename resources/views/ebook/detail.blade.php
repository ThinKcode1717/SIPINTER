@extends('layouts.master')

@section('topbar')
@include('part.topbar')
@endsection

@section('sidebar')
@include('part.sidebar')
@endsection

@section('judul')
<h1 class="text-primary">{{ $ebook->judul }}</h1>
@endsection

@section('content')
<div class="card mb-4">
    <div class="content m-4">
        <div class="row me-2">
            <div class="col-2">
                @if($ebook->gambar !=null)
                <img class="img mb-3" src="{{asset('/images/'.$ebook->gambar)}}" style="height:200px;width:200px">
                @else
                <img class="img mb-3" src="{{asset('/images/noImage.jpg')}}" style="height:200px;width:200px">
                @endif
            </div>
            <div class="col-10">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Kode ebook</th>
                            <th scope="col">Pengarang</th>
                            <th scope="col">Penerbit</th>
                            <th scope="col">Tahun Terbit</th>
                            <th scope="col">Letak</th>
                            <th scope="col">stock</th>
                            <th scope="col">rusak</th>
                            <th scope="col">Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th scope="row">1</th>
                            <td>{{ $ebook->kode_ebook }}</td>
                            <td>{{ $ebook->pengarang }}</td>
                            <td>{{ $ebook->penerbit }}</td>
                            <td>{{ $ebook->tahun_terbit }}</td>
                            <td>{{ $ebook->penempatan }}</td>
                            <td>{{ $ebook->stock }}</td>
                            <td>{{ $ebook->rusak }}</td>
                            <td>{{ $ebook->deskripsi }}</td>
                        </tr>
                    </tbody>
                </table>
                <!-- <h5 class="pengarang">Pengarang : <a href="#" class="text-primary" style="text-decoration: none">{{ $ebook->pengarang }}</a></h5>
                <h5 class="penerbit">Penerbit : <a href="#" class="text-primary" style="text-decoration: none">{{ $ebook->penerbit }}</a></h5>
                <h5 class="tahun_terbit">Tahun Terbit : <a href="#" class="text-primary" style="text-decoration: none">{{ $ebook->tahun_terbit }}</a></h5>
                <h5 class="deskripsi">Deskripsi : <br>
                    <p class="deskripsi mt-2" style="text-align:justify; text-justify:inter-word; text-indent:1rem; letter-spacing:.1rem; word-spacing:.1rem">{{ $ebook->deskripsi }}</p>
                </h5> -->
            </div>
        </div>


        <a href="/ebook" class="btn btn-primary">Kembali</a>
    </div>
</div>
@endsection