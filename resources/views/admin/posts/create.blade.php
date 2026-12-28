@extends('layouts.admin', [
    'title' => 'Tambah Berita',
    'heading' => 'Tambah Berita',
    'subheading' => 'Tulis berita baru untuk portal fakultas.',
])

@section('content')
    <div class="max-w-4xl rounded-md border border-light-outline-variant bg-putih-kebiruan p-6 shadow-sm">
        <form method="POST" action="{{ route('admin.posts.store') }}" enctype="multipart/form-data">
            @include('admin.posts._form', ['submitLabel' => 'Simpan Berita'])
        </form>
    </div>
@endsection
