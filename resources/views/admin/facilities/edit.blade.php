@extends('layouts.admin', [
    'title' => 'Ubah Fasilitas',
    'heading' => 'Ubah Fasilitas',
    'subheading' => 'Perbarui data fasilitas.',
])

@section('content')
    <div class="max-w-4xl rounded-md border border-light-outline-variant bg-putih-kebiruan p-6 shadow-sm">
        <form method="POST" action="{{ route('admin.facilities.update', $facility) }}" enctype="multipart/form-data">
            @method('PUT')
            @include('admin.facilities._form', ['submitLabel' => 'Simpan Perubahan'])
        </form>
    </div>
@endsection
