@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-group mb-2">
                {{-- Link kembali disesuaikan ke daftar kategori --}}
                <a href="{{url('categories')}}" class="btn btn-secondary">Kembali ke Daftar Kategori</a>
            </div>
            <div class="card">
                <div class="card-header">Detail Kategori</div>

                <div class="card-body">
                    <table class="table"> {{-- Ditambah class table agar lebih rapi --}}
                        <tr>
                            <th width="30%">Kode Kategori</th>
                            <td width="5%">:</td>
                            {{-- Menggunakan $data->code sesuai tabel categories --}}
                            <td>{{$data->code}}</td>
                        </tr>
                        <tr>
                            <th>Nama Kategori</th>
                            <td>:</td>
                            {{-- Menggunakan $data->name sesuai tabel categories --}}
                            <td>{{$data->name}}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Dibuat</th>
                            <td>:</td>
                            <td>{{$data->created_at->format('d M Y H:i')}}</td>
                        </tr>
                    </table>

                    <div class="mt-3">
                        {{-- Link Edit & Delete disesuaikan ke endpoint categories --}}
                        <a class="btn btn-info" href="{{url('categories/form/edit')}}/{{$data->id}}">Edit</a>
                        <a class="btn btn-danger" href="{{url('categories/delete')}}/{{$data->id}}" 
                           onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini?');">
                           Delete
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection