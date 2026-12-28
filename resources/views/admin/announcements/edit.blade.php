@extends('layouts.admin', [
    'title' => 'Ubah Pengumuman',
    'heading' => 'Ubah Pengumuman',
    'subheading' => 'Perbarui isi pengumuman.',
])

@section('content')
    <div class="max-w-4xl rounded-md border border-light-outline-variant bg-putih-kebiruan p-6 shadow-sm">
        <form method="POST" action="{{ route('admin.announcements.update', $announcement) }}">
            @method('PUT')
            @include('admin.announcements._form', ['submitLabel' => 'Simpan Perubahan'])
        </form>
    </div>
@endsection
