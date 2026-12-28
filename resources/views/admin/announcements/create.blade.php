@extends('layouts.admin', [
    'title' => 'Tambah Pengumuman',
    'heading' => 'Tambah Pengumuman',
    'subheading' => 'Buat pengumuman resmi baru.',
])

@section('content')
    <div class="max-w-4xl rounded-md border border-light-outline-variant bg-putih-kebiruan p-6 shadow-sm">
        <form method="POST" action="{{ route('admin.announcements.store') }}">
            @include('admin.announcements._form', ['submitLabel' => 'Simpan Pengumuman'])
        </form>
    </div>
@endsection
