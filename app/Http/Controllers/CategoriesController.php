<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoriesController extends Controller
{
    //
    public function index()
    {
        return view('categories.index.index');
    }

    public function search(Request $request)
    {
        $code = $request->code;
        $name = $request->name;

        $data_search = Category::query();

        if (!empty($code)) {
            $data_search->where('code', $code);
        }

        if (!empty($name)) {
            $data_search->where('name', 'LIKE', '%' . $name . '%');
        }

        $data_search = $data_search->select('id', 'code', 'name')
            ->orderBy('id')
            ->get();

        return response()->json([
            'status' => 200,
            'data' => $data_search
        ]);
    }

    // public function formView($method, $id = 0)
    // {
    //     if ($method == 'new') {
    //         // Gunakan object kosong agar di view tidak error saat panggil $item->name
    //         $item = new Category();
    //     } else {
    //         $item = Category::findOrFail($id);
    //     }


    //     $data['item'] = $item;
    //     $data['method'] = $method;


    //     // dd($data);

    //     return view('categories.form.index', $data);
    // }

    public function formView($method, $id = 0)
    {
        $category = ($method == 'new') ? new Category() : Category::findOrFail($id);

        return view('categories.form.index', [
            'category' => $category, // Pastikan key-nya bernama 'category'
            'method' => $method
        ]);
    }

    public function singleView($kode)
    {
        $data['data'] = Category::where('code', $kode)->first();
        return view('categories.single.index', $data);
    }

    public function formSubmit(Request $request, $method, $id = 0)
    {
        // 1. Validasi: kode wajib angka (numeric) dan 1-4 digit
        $rules = [
            'nama' => 'required|string|max:255',
            'kode' => [
                'required',
                'numeric',            // Validasi hanya angka
                'digits_between:1,4', // Validasi panjang digit 1 sampai 4
            ],
        ];

        // Cek keunikan kolom 'code' di tabel 'categories'
        if ($method == 'new') {
            $rules['kode'][] = 'unique:categories,code';
        } else {
            $rules['kode'][] = 'unique:categories,code,' . $id;
        }

        $request->validate($rules);

        // 2. Inisialisasi Model
        $category = ($method == 'new') ? new Category() : Category::findOrFail($id);

        // 3. Pemetaan Field (Mapping)
        $category->name = $request->nama;
        $category->code = $request->kode;

        $category->save();

        return redirect('categories')->with('success', 'Data Kategori berhasil disimpan!');
    }

    public function delete($id)
    {
        Category::find($id)->delete();
        return redirect('categories');
    }


}
