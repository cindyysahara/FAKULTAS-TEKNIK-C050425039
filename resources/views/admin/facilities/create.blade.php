@extends('layouts.admin', [
    'title' => 'Tambah Fasilitas',
    'heading' => 'Tambah Fasilitas',
    'subheading' => 'Tambahkan fasilitas baru.',
])

@section('content')
    <div class="max-w-4xl rounded-md border border-light-outline-variant bg-putih-kebiruan p-6 shadow-sm">
        <form method="POST" action="{{ route('admin.facilities.store') }}" enctype="multipart/form-data">
            @include('admin.facilities._form', ['submitLabel' => 'Simpan Fasilitas'])
        </form>
    </div>
@endsection
