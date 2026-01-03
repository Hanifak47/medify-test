<?php

namespace App\Http\Controllers;

use App\Models\MasterItem;
use Illuminate\Http\Request;


use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class MasterItemsController extends Controller
{
    public function index()
    {
        return view('master_items.index.index');
    }

    public function search(Request $request)
    {
        $kode = $request->kode;
        $nama = $request->nama;
        $hargamin = $request->hargamin;
        $hargamax = $request->hargamax;

        $data_search = MasterItem::query();

        if (!empty($kode)) {
            $data_search->where('kode', $kode);
        }

        if (!empty($nama)) {
            $data_search->where('nama', 'LIKE', '%' . $nama . '%');
        }

        // Perbaikan Logika Harga: Dipisah agar bisa jalan sendiri-sendiric
        if (!empty($hargamin)) {
            $data_search->where('harga_beli', '>=', $hargamin);
        }

        if (!empty($hargamax)) {
            $data_search->where('harga_beli', '<=', $hargamax);
        }

        // Pastikan kolom 'foto' juga diambil jika ingin ditampilkan di hasil search
        $data_search = $data_search->select('kode', 'nama', 'jenis', 'harga_beli', 'laba', 'supplier', 'foto')
            ->orderBy('id')
            ->get();

        return response()->json([
            'status' => 200,
            'data' => $data_search
        ]);
    }

    public function formView($method, $id = 0)
    {
        if ($method == 'new') {
            $item = [];
        } else {
            $item = MasterItem::find($id);
        }
        $data['item'] = $item;
        $data['method'] = $method;
        return view('master_items.form.index', $data);
    }

    public function singleView($kode)
    {
        $data = MasterItem::where('kode', $kode)->first();
        $categories = \App\Models\Category::pluck('name', 'id');

        return view('master_items.single.index', [
            'data' => $data,
            'categories' => $categories,
        ]);
    }

    public function formSubmit(Request $request, $method, $id = 0)
    {

        if ($method == 'new') {
            $data_item = new MasterItem;
            $kode = MasterItem::count('id');
            $kode = $kode + 1;
            $kode = str_pad($kode, 5, '0', STR_PAD_LEFT);
            sleep(3);
        } else {
            $data_item = MasterItem::find($id);
            $kode = $data_item->kode;
        }

        $data_item->nama = $request->nama;
        $data_item->harga_beli = $request->harga_beli;
        $data_item->laba = $request->laba;
        $data_item->kode = $kode;
        $data_item->supplier = $request->supplier;
        $data_item->jenis = $request->jenis;


        // =========================
        // MEKANISME UPLOAD FOTO
        // =========================
        if ($request->hasFile('foto')) {

            // jika EDIT dan sudah ada foto lama → hapus dulu
            if ($method !== 'new' && $data_item->foto) {
                $this->deletePhoto($data_item->foto);
            }

            // upload foto baru
            $photoPath = $this->uploadPhoto($request->file('foto'));

            // simpan path ke DB
            $data_item->foto = $photoPath;
        }

        $data_item->save();

        return redirect('master-items');
    }

    public function delete($id)
    {
        $item = MasterItem::find($id);

        if (!$item) {
            return redirect('master-items');
        }

        // hapus foto jika ada
        if (!empty($item->foto)) {
            Storage::disk('public')->delete($item->foto);
        }

        $item->delete();

        return redirect('master-items');
    }


    public function updateRandomData()
    {
        $data = MasterItem::get();
        foreach ($data as $item) {
            $kode = $item->id;
            $kode = str_pad($kode, 5, '0', STR_PAD_LEFT);

            $item->harga_beli = rand(100, 1000000);
            $item->laba = rand(10, 99);
            $item->kode = $kode;
            $item->supplier = $this->getRandomSupplier();
            $item->jenis = $this->getRandomJenis();
            $item->save();
        }
    }

    private function getRandomSupplier()
    {
        $array = ['Tokopaedi', 'Bukulapuk', 'TokoBagas', 'E Commurz', 'Blublu'];
        $random = rand(0, 4);
        return $array[$random];
    }

    private function getRandomJenis()
    {
        $array = ['Obat', 'Alkes', 'Matkes', 'Umum', 'ATK'];
        $random = rand(0, 4);
        return $array[$random];
    }

    private function uploadPhoto(UploadedFile $photo)
    {
        // Menyimpan file ke disk 'public' di dalam folder 'items'
        return $photo->store('items', 'public');
    }

    private function deletePhoto(string $photoPath)
    {
        // Mengambil nama file dari path dan membentuk path relatif
        $relativePath = 'items/' . basename($photoPath);

        // Memeriksa dan menghapus file jika ada
        if (Storage::disk('public')->exists($relativePath)) {
            Storage::disk('public')->delete($relativePath);
        }
    }

    public function attach(Request $request)
    {
        dd($request);
    }
}
