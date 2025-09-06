@extends('layouts.master')

@section('sidebar')
@include('part.sidebar')
@endsection

@section('topbar')
@include('part.topbar')
@endsection

@section('judul')
<h2 class="text-success">Daftar ebook</h2>
@endsection

@section('content')
@if (Auth::user()->isAdmin == 1)
<a href="/ebook/create" class="btn btn-info mb-3">Tambah ebook</a>
@endif

<form class="navbar-search mb-3" action="/ebook" method="GET">
    <div class="input-group border border-success rounded">
        <input type="search" name="search" class="form-control bg-light border-1 small" placeholder="Cari Judul ebook" aria-label="Search" aria-describedby="basic-addon2">
        <div class="input-group-append">
            <button class="btn btn-success" type="submit">
                <i class="fas fa-search fa-sm"></i>
            </button>
        </div>
    </div>
</form>

<div class="card container-fluid mb-3">

    <div class="row d-flex flex-wrap justify-content-center">

        @forelse ($ebook as $item)
        <div class="col-auto my-2" style="width:18rem;">
            <div class="card mx-2 my-2" style="min-height:28rem;">
                @isset ($item->gambar)
                <img class="card-img-top" style="max-height:180px;" src="{{ asset('/images/cover_buku/' . $item->gambar) }}">
                @else
                <img class="card-img-top" style="height:200px;" src="{{ asset('/images/cover_buku/noImage.jpg') }}">
                @endisset
                <div class="card-body d-flex flex-column justify-content-between">
                    <div class="detai-ebook">
                        <h5 class="card-title text-primary"><a href="/ebook/{{ $item->id }}" style="text-decoration: none; font-size:1rem;font-weight:bold;">
                                {{ $item->judul }}</a></h5>
                        <p class="cart-text m-0">Kode ebook : {{ $item->kode_ebook }}</p>
                        <p class="card-text m-0">Pengarang : {{ $item->pengarang }}</p>
                        <p class="card-text m-0">Penerbit : {{ $item->penerbit }}</p>
                        <p class="card-text m-0">Kategori : </p>
                        <p class="text-success">
                            @foreach ($item->kategori_ebook as $kategori )
                            <a href="/kategori/{{$kategori->id}}" style="text-decoration: none;" > {{ $kategori->nama, }}</a>,
                            @endforeach
                        </p>
                        <p class="card-text m-0">Stock ebook : {{$item->stock }}</p>
                        <p class="card-text m-0">Status : {{$item->status }}</p>
                    </div>
                    @if (Auth::user()->isAdmin == 1)
                    <div class="button-area d-grid p-2">
                        <button class="col-4 btn-sm btn-info"><a href="/ebook/{{ $item->id }}" style="text-decoration: none; color:white;">Detail</a></button>
                        <button class="col-3 btn-sm btn-warning"><a href="/ebook/{{ $item->id }}/edit" style="text-decoration: none;color:white">Edit</a></button>
                        <button class="col-4 btn-sm btn-danger"><a data-toggle="modal" data-target="#DeleteModal{{ $item->id }}">Delete</a></button>
                        <button class="col-11 btn-sm btn-info mx-1 mt-1"><a href="/download-ebook/{{ $item->id }}" style="text-decoration: none; color:white;">Download</a></button>
                    </div>
                    @endif

                    @if (Auth::user()->isAdmin == 0)
                    <div class="button-area d-flex justify-content-end">
                        <button class="btn-sm btn-info px-2"> <a href="/ebook/{{ $item->id }}" style="text-decoration: none; color:white;">Detail</a></button>
                    </div>
                    @endif

                    <!--Delete Modal -->
                    <div class="modal fade" id="DeleteModal{{ $item->id }}" tabindex="-1" role="dialog" aria-labelledby="ModalLabelDelete" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="ModalLabelDelete">Ohh No!</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <p>Are you sure you want to delete?</p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline-primary" data-dismiss="modal">Cancel</button>
                                    <form action="/ebook/{{ $item->id }}" method="post">
                                        @csrf
                                        @method('delete')
                                        <button class="btn btn-outline-danger px-4" type="submit" value="delete">Delete</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    </form>
                </div>
            </div>
        </div>
        @empty
        <h1 class="text-dark mt-3">Tidak ada ebook</h1>
        @endforelse

    </div>

    <div class="d-flex justify-content-between mx-2 my-2">
        <p class="text-dark my-2">Menampilkan {{ $ebook->currentPage() }} dari {{ $ebook->lastPage() }} Halaman</p>

        {{ $ebook->links() }}
    </div>

</div>
@endsection