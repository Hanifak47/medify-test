@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 d-flex justify-content-between align-items-center mb-2">
                <div>
                    <a href="{{url('master-items')}}" class="btn btn-secondary">Kelola data master</a>
                </div>
                <div>
                    <a href="{{url('categories/form/new')}}" class="btn btn-secondary">+ Master Category</a>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Daftar Master Categories</div>
                    <div class="card-body">
                        @include('categories.index.filter')
                        @include('categories.index.table')
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    @include('categories.index.js')
@endsection