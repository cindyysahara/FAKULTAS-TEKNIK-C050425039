@csrf

<div class="grid gap-5 md:grid-cols-2">
    <div class="md:col-span-2">
        <label for="name" class="block font-label text-label-md text-navy-gelap">Nama fasilitas <span class="text-light-error">*</span></label>
        <input id="name" name="name" type="text" value="{{ old('name', $facility->name) }}" required maxlength="150"
            class="mt-2 min-h-11 w-full rounded-md border border-light-outline bg-light-surface-container-lowest px-4 py-2 text-body-md text-light-on-surface focus:border-navy-gelap focus:outline-none focus:ring-2 focus:ring-cyan-terang"
            placeholder="Contoh: Perpustakaan Teknik Terpadu">
        @error('name') <p class="mt-2 text-body-sm text-light-error">{{ $message }}</p> @enderror
        @error('slug') <p class="mt-2 text-body-sm text-light-error">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="description" class="block font-label text-label-md text-navy-gelap">Deskripsi <span class="text-light-error">*</span></label>
        <textarea id="description" name="description" rows="5" required
            class="mt-2 w-full rounded-md border border-light-outline bg-light-surface-container-lowest px-4 py-3 text-body-md text-light-on-surface focus:border-navy-gelap focus:outline-none focus:ring-2 focus:ring-cyan-terang"
            placeholder="Jelaskan fasilitas yang tersedia">{{ old('description', $facility->description) }}</textarea>
        @error('description') <p class="mt-2 text-body-sm text-light-error">{{ $message }}</p> @enderror
    </div>

    <x-admin.image-field label="Foto fasilitas" :current="$facility->image" :alt="$facility->name ?? 'Foto fasilitas'" />
</div>

<x-admin.form-actions :cancel-url="route('admin.facilities.index')" :submit-label="$submitLabel" />
