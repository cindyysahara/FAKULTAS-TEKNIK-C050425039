@extends('layouts.admin', [
    'title' => 'Tambah Program Studi',
    'heading' => 'Tambah Program Studi',
    'subheading' => 'Tambahkan program studi baru.',
])

@section('content')
    <div class="max-w-4xl rounded-md border border-light-outline-variant bg-putih-kebiruan p-6 shadow-sm">
        <form method="POST" action="{{ route('admin.study-programs.store') }}" enctype="multipart/form-data">
            @include('admin.study-programs._form', ['submitLabel' => 'Simpan Program Studi'])
        </form>
    </div>
@endsection
