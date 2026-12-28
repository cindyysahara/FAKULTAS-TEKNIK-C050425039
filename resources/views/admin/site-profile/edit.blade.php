@extends('layouts.admin', [
    'title' => 'Profil Fakultas',
    'heading' => 'Profil Fakultas',
    'subheading' => 'Ubah sambutan dekan, visi, dan misi Fakultas Teknik.',
])

@section('content')
    <div class="max-w-4xl rounded-md border border-light-outline-variant bg-putih-kebiruan p-6 shadow-sm">
        <form method="POST" action="{{ route('admin.site-profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid gap-5 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label for="dean_name" class="block font-label text-label-md text-navy-gelap">Nama dekan <span class="text-light-error">*</span></label>
                    <input id="dean_name" name="dean_name" type="text" value="{{ old('dean_name', $profile->dean_name) }}" required maxlength="150"
                        class="mt-2 min-h-11 w-full rounded-md border border-light-outline bg-light-surface-container-lowest px-4 py-2 text-body-md text-light-on-surface focus:border-navy-gelap focus:outline-none focus:ring-2 focus:ring-cyan-terang"
                        placeholder="Nama lengkap beserta gelar dekan">
                    @error('dean_name') <p class="mt-2 text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <x-admin.image-field
                    name="dean_photo"
                    remove-name="remove_dean_photo"
                    label="Foto dekan"
                    :current="$profile->dean_photo"
                    :alt="'Foto '.($profile->dean_name ?? 'Dekan')"
                />

                <div class="md:col-span-2">
                    <label for="greeting" class="block font-label text-label-md text-navy-gelap">Sambutan dekan <span class="text-light-error">*</span></label>
                    <textarea id="greeting" name="greeting" rows="6" required
                        class="mt-2 w-full rounded-md border border-light-outline bg-light-surface-container-lowest px-4 py-3 text-body-md text-light-on-surface focus:border-navy-gelap focus:outline-none focus:ring-2 focus:ring-cyan-terang"
                        placeholder="Tulis kata sambutan dekan">{{ old('greeting', $profile->greeting) }}</textarea>
                    @error('greeting') <p class="mt-2 text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="vision" class="block font-label text-label-md text-navy-gelap">Visi <span class="text-light-error">*</span></label>
                    <textarea id="vision" name="vision" rows="3" required
                        class="mt-2 w-full rounded-md border border-light-outline bg-light-surface-container-lowest px-4 py-3 text-body-md text-light-on-surface focus:border-navy-gelap focus:outline-none focus:ring-2 focus:ring-cyan-terang"
                        placeholder="Visi Fakultas Teknik">{{ old('vision', $profile->vision) }}</textarea>
                    @error('vision') <p class="mt-2 text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="mission" class="block font-label text-label-md text-navy-gelap">Misi <span class="text-light-error">*</span></label>
                    <textarea id="mission" name="mission" rows="6" required
                        class="mt-2 w-full rounded-md border border-light-outline bg-light-surface-container-lowest px-4 py-3 text-body-md text-light-on-surface focus:border-navy-gelap focus:outline-none focus:ring-2 focus:ring-cyan-terang"
                        placeholder="Tulis satu poin misi per baris">{{ old('mission', $profile->mission) }}</textarea>
                    <p class="mt-2 text-body-sm text-light-on-surface-variant">Tulis satu poin misi per baris agar tampil sebagai daftar di halaman profil.</p>
                    @error('mission') <p class="mt-2 text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <x-admin.form-actions :cancel-url="route('admin.dashboard')" submit-label="Simpan Profil Fakultas" />
        </form>
    </div>
@endsection
