<div class="mb-4">
    <label for="name" class="block font-medium">Nama perusahaan</label>
    <input id="name" name="name" type="text" maxlength="150" required
        value="{{ old('name', $profile->name ?? '') }}" class="w-full border rounded px-3 py-2 mt-1">
    @error('name') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label for="about" class="block font-medium">Tentang perusahaan</label>
    <textarea id="about" name="about" rows="5" required class="w-full border rounded px-3 py-2 mt-1">{{ old('about', $profile->about ?? '') }}</textarea>
    @error('about') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label for="vision" class="block font-medium">Visi</label>
    <textarea id="vision" name="vision" rows="3" class="w-full border rounded px-3 py-2 mt-1">{{ old('vision', $profile->vision ?? '') }}</textarea>
    @error('vision') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label for="mission" class="block font-medium">Misi</label>
    <textarea id="mission" name="mission" rows="3" class="w-full border rounded px-3 py-2 mt-1">{{ old('mission', $profile->mission ?? '') }}</textarea>
    @error('mission') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label for="address" class="block font-medium">Alamat</label>
    <input id="address" name="address" type="text" maxlength="255"
        value="{{ old('address', $profile->address ?? '') }}" class="w-full border rounded px-3 py-2 mt-1">
    @error('address') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label for="phone" class="block font-medium">Telepon</label>
    <input id="phone" name="phone" type="text" maxlength="30"
        value="{{ old('phone', $profile->phone ?? '') }}" class="w-full border rounded px-3 py-2 mt-1">
    @error('phone') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label for="email" class="block font-medium">Email</label>
    <input id="email" name="email" type="email" maxlength="150"
        value="{{ old('email', $profile->email ?? '') }}" class="w-full border rounded px-3 py-2 mt-1">
    @error('email') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="mb-6">
    <label for="logo" class="block font-medium">Logo (opsional)</label>
    <input id="logo" name="logo" type="file" accept="image/jpeg,image/png" class="mt-1">
    @error('logo') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    @if(isset($profile) && $profile->logo)
        <img src="{{ \Illuminate\Support\Facades\Storage::url($profile->logo) }}" alt="Logo {{ $profile->name }}" class="mt-3 h-20">
    @endif
</div>
