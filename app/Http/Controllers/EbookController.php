<?php

namespace App\Http\Controllers;

use File;
use App\Models\Ebook;
use App\Models\Profile;
use App\Models\Kategori;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;


class EbookController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->has('search')) {
            $ebook = Ebook::where('judul', 'like', '%' . $request->search . '%')->paginate(6);
        } else {
            $ebook = Ebook::paginate(8);
        }
        $iduser = Auth::id();
        $profile = Profile::where('users_id', $iduser)->first();
        return view('ebook.tampil', ['ebook' => $ebook, 'profile' => $profile]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $kategori = Kategori::all();
        $ebook = Ebook::all();
        $iduser = Auth::id();
        $profile = Profile::where('users_id', $iduser)->first();
        return view('ebook.tambah', ['ebook' => $ebook, 'profile' => $profile, 'kategori' => $kategori]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate(
            [
                'judul' => 'required',
                'kategori_ebook' => 'required',
                'penerbit' => 'required',
                'tahun_terbit' => 'required',
                'gambar' => 'nullable|mimes:jpg,jpeg,png|max:2048',
                'file' => 'required|mimes:pdf|max:100000',
            ],
            [
                'judul.required' => 'judul tidak boleh kosong',
                'kategori_ebook.required' => 'Harap masukan kategori',
                'penerbit.requiered' => 'penerbit tidak boleh kosong',
                'tahun_terbit.required' => 'harap isi tahun terbit',
                'gambar.mimes' => 'Gambar Harus Berupa jpg,jpeg,atau png',
                'gambar.max' => 'ukuran gambar tidak boleh lebih dari 2048 MB',
                'file.mimes' => 'Gambar Harus Berupa pdf',
                'file.max' => 'ukuran gambar tidak boleh lebih dari 100000 MB',
            ],
        );

        $file = $request->file('file');
        $file_extension = $file->getClientOriginalExtension();
        $file_name = time() . '.' . $file_extension;
        $file->move(public_path('download'), $file_name);

        $nama_gambar = null;
        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar');
            $nama_gambar = time() . '.' . $gambar->extension();
            $gambar->move(public_path('images/cover_buku'), $nama_gambar);
        }

        $ebook = Ebook::create([
            'judul' => $request['judul'],
            'pengarang' => $request['pengarang'],
            'penerbit' => $request['penerbit'],
            'tahun_terbit' => $request['tahun_terbit'],
            'gambar' => $nama_gambar,
            'file_path' => $file_name, // Simpan path file
        ]);

        $ebook->kategori_ebook()->sync($request->kategori_ebook);

        Alert::success('Berhasil', 'Berhasil Menambakan Data ebook');
        return redirect('/ebook');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $ebook = Ebook::find($id);
        $iduser = Auth::id();
        $profile = Profile::where('users_id', $iduser)->first();
        return view('ebook.detail', ['ebook' => $ebook, 'profile' => $profile]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $iduser = Auth::id();
        $kategori = Kategori::all();
        $profile = Profile::where('users_id', $iduser)->first();
        $ebook = Ebook::find($id);
        return view('ebook.edit', ['ebook' => $ebook, 'profile' => $profile, 'kategori' => $kategori]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {

        try {
            $ebook = Ebook::find($id);
            $kategori = Kategori::find($id);
            $request->validate(
                [
                    'judul' => 'required',
                    'kategori' => 'required',
                    'penerbit' => 'required',
                    'tahun_terbit' => 'required',
                    'gambar' => 'nullable|mimes:jpg,jpeg,png|max:2048',
                    'file' => 'required|mimes:pdf|max:500000',
                ],
                [
                    'judul.required' => 'judul tidak boleh kosong',
                    'judul.required' => 'kategori tidak boleh kosong',
                    'penerbit.required' => 'penerbit tidak boleh kosong',
                    'tahun_terbit.required' => 'harap isi tahun terbit',
                    'gambar.mimes' => 'Gambar Harus Berupa jpg,jpeg,atau png',
                    'gambar.max' => 'ukuran gambar tidak boleh lebih dari 2 MB',
                    'file.mimes' => 'file Harus Berupa pdf',
                    'file.max' => 'ukuran file tidak boleh lebih dari 500 MB',
                ],
            );

            if ($request->has('gambar')) {
                $path = 'images/cover_ebook/';
                File::delete($path . $ebook->gambar);

                $nama_gambar = time() . '.' . $request->gambar->extension();

                $request->gambar->move(public_path($path), $nama_gambar);

                $ebook->gambar = $nama_gambar;

                $ebook->kategori_ebook()->sync($request->kategori_ebook);
                $ebook->save();
            }

            $ebook->judul = $request->judul;
            $ebook->pengarang = $request->pengarang;
            $ebook->penerbit = $request->penerbit;
            $ebook->tahun_terbit = $request->tahun_terbit;
            $ebook->kategori_ebook()->sync($request->kategori_ebook);
            $ebook->save();

            Alert::success('Berhasil', 'Update Berhasil');
            return redirect('/ebook');
        } catch (\Exception $e) {
            // Tangani error
            Session::flash('error', 'Terjadi kesalahan: ' . $e->getMessage());
            return redirect()->back();
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $ebook = Ebook::find($id);

        $ebook->delete();

        Alert::success('Berhasil', 'ebook Berhasil Terhapus');
        return redirect('ebook');
    }

    public function downloadEbook($id)
    {
        $ebook = Ebook::findOrFail($id);

        // Ambil file_path dari model Ebook
        $file_path = $ebook->file_path;

        // Pastikan file_path ada
        if (!$file_path || !file_exists(public_path('download/' . $file_path))) {
            alert()->error('Error', 'File PDF tidak ditemukan di penyimpanan.');
            return redirect()->back();
        }

        // Berikan response untuk mengunduh file PDF dengan nama yang ditentukan
        return response()->download(
            public_path('download/' . $file_path),
            $ebook->judul . '.pdf',
            ['Content-Type' => 'application/pdf']
        );
    }
}
