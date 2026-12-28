@extends('layouts.admin', [
    'title' => 'Tambah Laboratorium',
    'heading' => 'Tambah Laboratorium',
    'subheading' => 'Isi data laboratorium baru.',
])

@section('content')
    <div class="max-w-4xl rounded-md border border-light-outline-variant bg-putih-kebiruan p-6 shadow-sm">
        <form method="POST" action="{{ route('admin.laboratories.store') }}" enctype="multipart/form-data">
            @include('admin.laboratories._form', ['submitLabel' => 'Simpan Laboratorium'])
        </form>
    </div>
@endsection
