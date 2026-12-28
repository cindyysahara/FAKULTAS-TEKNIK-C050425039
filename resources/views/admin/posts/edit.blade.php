@extends('layouts.admin', [
    'title' => 'Ubah Berita',
    'heading' => 'Ubah Berita',
    'subheading' => 'Perbarui data berita.',
])

@section('content')
    <div class="max-w-4xl rounded-md border border-light-outline-variant bg-putih-kebiruan p-6 shadow-sm">
        <form method="POST" action="{{ route('admin.posts.update', $post) }}" enctype="multipart/form-data">
            @method('PUT')
            @include('admin.posts._form', ['submitLabel' => 'Simpan Perubahan'])
        </form>
    </div>
@endsection
