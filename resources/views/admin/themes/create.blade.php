@extends('layouts.admin')
@section('title','Tambah Tema')
@section('page_title','Tambah Tema')
@section('content')
<div class="page-header">
    <h2 class="page-title">Tambah Tema Baru</h2>
    <a href="{{ route('admin.themes.index') }}" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>
<div class="card" style="max-width:700px">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.themes.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.themes._form')
            <div style="display:flex;gap:1rem;justify-content:flex-end;margin-top:1.5rem">
                <a href="{{ route('admin.themes.index') }}" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
