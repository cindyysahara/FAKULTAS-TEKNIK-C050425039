@extends('layouts.admin', [
    'title' => 'Ubah Program Studi',
    'heading' => 'Ubah Program Studi',
    'subheading' => 'Perbarui data program studi.',
])

@section('content')
    <div class="max-w-4xl rounded-md border border-light-outline-variant bg-putih-kebiruan p-6 shadow-sm">
        <form method="POST" action="{{ route('admin.study-programs.update', $program) }}" enctype="multipart/form-data">
            @method('PUT')
            @include('admin.study-programs._form', ['submitLabel' => 'Simpan Perubahan'])
        </form>
    </div>
@endsection
