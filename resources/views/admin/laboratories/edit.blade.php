@extends('layouts.admin', [
    'title' => 'Ubah Laboratorium',
    'heading' => 'Ubah Laboratorium',
    'subheading' => 'Perbarui data laboratorium.',
])

@section('content')
    <div class="max-w-4xl rounded-md border border-light-outline-variant bg-putih-kebiruan p-6 shadow-sm">
        <form method="POST" action="{{ route('admin.laboratories.update', $laboratory) }}" enctype="multipart/form-data">
            @method('PUT')
            @include('admin.laboratories._form', ['submitLabel' => 'Simpan Perubahan'])
        </form>
    </div>
@endsection
