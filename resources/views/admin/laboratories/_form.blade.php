@csrf

<div class="grid gap-5 md:grid-cols-2">
    <div class="md:col-span-2">
        <label for="name" class="block font-label text-label-md text-navy-gelap">Nama laboratorium <span class="text-light-error">*</span></label>
        <input id="name" name="name" type="text" value="{{ old('name', $laboratory->name) }}" required maxlength="150"
            class="mt-2 min-h-11 w-full rounded-md border border-light-outline bg-light-surface-container-lowest px-4 py-2 text-body-md text-light-on-surface focus:border-navy-gelap focus:outline-none focus:ring-2 focus:ring-cyan-terang"
            placeholder="Contoh: Lab Sistem Kendali & Robotika">
        @error('name') <p class="mt-2 text-body-sm text-light-error">{{ $message }}</p> @enderror
        @error('slug') <p class="mt-2 text-body-sm text-light-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="study_program_id" class="block font-label text-label-md text-navy-gelap">Program studi <span class="text-light-error">*</span></label>
        <select id="study_program_id" name="study_program_id" required
            class="mt-2 min-h-11 w-full rounded-md border border-light-outline bg-light-surface-container-lowest px-4 py-2 text-body-md text-light-on-surface focus:border-navy-gelap focus:outline-none focus:ring-2 focus:ring-cyan-terang">
            <option value="">Pilih program studi</option>
            @foreach ($studyPrograms as $program)
                <option value="{{ $program->id }}" @selected((string) old('study_program_id', $laboratory->study_program_id) === (string) $program->id)>
                    {{ $program->name }}
                </option>
            @endforeach
        </select>
        @error('study_program_id') <p class="mt-2 text-body-sm text-light-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="capacity" class="block font-label text-label-md text-navy-gelap">Kapasitas (orang) <span class="text-light-error">*</span></label>
        <input id="capacity" name="capacity" type="number" min="1" value="{{ old('capacity', $laboratory->capacity) }}" required
            class="mt-2 min-h-11 w-full rounded-md border border-light-outline bg-light-surface-container-lowest px-4 py-2 text-body-md text-light-on-surface focus:border-navy-gelap focus:outline-none focus:ring-2 focus:ring-cyan-terang"
            placeholder="Contoh: 32">
        @error('capacity') <p class="mt-2 text-body-sm text-light-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="location" class="block font-label text-label-md text-navy-gelap">Lokasi <span class="text-light-error">*</span></label>
        <input id="location" name="location" type="text" value="{{ old('location', $laboratory->location) }}" required maxlength="255"
            class="mt-2 min-h-11 w-full rounded-md border border-light-outline bg-light-surface-container-lowest px-4 py-2 text-body-md text-light-on-surface focus:border-navy-gelap focus:outline-none focus:ring-2 focus:ring-cyan-terang"
            placeholder="Contoh: Gedung A, Lantai 2 (Ruang A-204)">
        @error('location') <p class="mt-2 text-body-sm text-light-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="head_name" class="block font-label text-label-md text-navy-gelap">Kepala laboratorium <span class="text-light-error">*</span></label>
        <input id="head_name" name="head_name" type="text" value="{{ old('head_name', $laboratory->head_name) }}" required maxlength="150"
            class="mt-2 min-h-11 w-full rounded-md border border-light-outline bg-light-surface-container-lowest px-4 py-2 text-body-md text-light-on-surface focus:border-navy-gelap focus:outline-none focus:ring-2 focus:ring-cyan-terang"
            placeholder="Nama kepala laboratorium">
        @error('head_name') <p class="mt-2 text-body-sm text-light-error">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="description" class="block font-label text-label-md text-navy-gelap">Deskripsi <span class="text-light-error">*</span></label>
        <textarea id="description" name="description" rows="5" required
            class="mt-2 w-full rounded-md border border-light-outline bg-light-surface-container-lowest px-4 py-3 text-body-md text-light-on-surface focus:border-navy-gelap focus:outline-none focus:ring-2 focus:ring-cyan-terang"
            placeholder="Jelaskan fungsi dan fasilitas laboratorium">{{ old('description', $laboratory->description) }}</textarea>
        @error('description') <p class="mt-2 text-body-sm text-light-error">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="image" class="block font-label text-label-md text-navy-gelap">Foto laboratorium</label>
        <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
            class="mt-2 block w-full rounded-md border border-light-outline bg-light-surface-container-lowest px-3 py-2 text-body-sm text-light-on-surface file:mr-4 file:rounded file:border-0 file:bg-latar file:px-3 file:py-2 file:font-label file:text-label-sm file:text-navy-gelap">
        <p class="mt-2 text-body-sm text-light-on-surface-variant">Format JPG, JPEG, PNG, atau WebP. Maksimal 2 MB.</p>
        @error('image') <p class="mt-2 text-body-sm text-light-error">{{ $message }}</p> @enderror

        @if ($laboratory->image)
            <div class="mt-4">
                <p class="mb-2 text-body-sm text-light-on-surface-variant">Foto saat ini:</p>
                <img src="{{ \Illuminate\Support\Facades\Storage::disk(config('filesystems.media_disk', 'public'))->url($laboratory->image) }}" alt="Foto {{ $laboratory->name }}" class="h-40 w-full max-w-sm rounded-md border border-light-outline-variant object-cover">
            </div>
        @endif
    </div>
</div>

<div class="mt-8 flex flex-wrap gap-3">
    <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-md bg-navy-gelap px-5 py-2.5 font-label text-label-lg text-putih-kebiruan transition hover:bg-navy-gelap focus:outline-none focus:ring-2 focus:ring-cyan-terang">
        {{ $submitLabel }}
    </button>
    <a href="{{ route('admin.laboratories.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-md border border-light-outline px-5 py-2.5 font-label text-label-lg text-navy-gelap transition hover:bg-latar">
        Batal
    </a>
</div>
