@csrf

<div class="grid gap-5 md:grid-cols-2">
    <div>
        <label for="name" class="block font-label text-label-md text-navy-gelap">Nama program studi <span class="text-light-error">*</span></label>
        <input id="name" name="name" type="text" value="{{ old('name', $program->name) }}" required maxlength="150"
            class="mt-2 min-h-11 w-full rounded-md border border-light-outline bg-light-surface-container-lowest px-4 py-2 text-body-md text-light-on-surface focus:border-navy-gelap focus:outline-none focus:ring-2 focus:ring-cyan-terang"
            placeholder="Contoh: Teknik Informatika">
        @error('name') <p class="mt-2 text-body-sm text-light-error">{{ $message }}</p> @enderror
        @error('slug') <p class="mt-2 text-body-sm text-light-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="degree" class="block font-label text-label-md text-navy-gelap">Jenjang <span class="text-light-error">*</span></label>
        <select id="degree" name="degree" required
            class="mt-2 min-h-11 w-full rounded-md border border-light-outline bg-light-surface-container-lowest px-4 py-2 text-body-md text-light-on-surface focus:border-navy-gelap focus:outline-none focus:ring-2 focus:ring-cyan-terang">
            @foreach ($degrees as $degree)
                <option value="{{ $degree }}" @selected(old('degree', $program->degree) === $degree)>{{ $degree }}</option>
            @endforeach
        </select>
        @error('degree') <p class="mt-2 text-body-sm text-light-error">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="description" class="block font-label text-label-md text-navy-gelap">Deskripsi <span class="text-light-error">*</span></label>
        <textarea id="description" name="description" rows="6" required
            class="mt-2 w-full rounded-md border border-light-outline bg-light-surface-container-lowest px-4 py-3 text-body-md text-light-on-surface focus:border-navy-gelap focus:outline-none focus:ring-2 focus:ring-cyan-terang"
            placeholder="Jelaskan profil dan keunggulan program studi">{{ old('description', $program->description) }}</textarea>
        @error('description') <p class="mt-2 text-body-sm text-light-error">{{ $message }}</p> @enderror
    </div>

    <x-admin.image-field label="Gambar program studi" :current="$program->image" :alt="$program->name ?? 'Gambar program studi'" />
</div>

<x-admin.form-actions :cancel-url="route('admin.study-programs.index')" :submit-label="$submitLabel" />
