<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Nama Tempat</label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $place->name ?? '') }}">
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Kategori</label>
        <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
            <option value="">-- Pilih --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $place->category_id ?? '') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Lokasi</label>
    <input type="text" name="location" class="form-control @error('location') is-invalid @enderror"
           value="{{ old('location', $place->location ?? '') }}" placeholder="Contoh: Kab. Malang, Jawa Timur">
    @error('location') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $place->description ?? '') }}</textarea>
    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">Estimasi Biaya (Rp)</label>
        <input type="number" name="estimated_cost" class="form-control @error('estimated_cost') is-invalid @enderror"
               value="{{ old('estimated_cost', $place->estimated_cost ?? 0) }}">
        @error('estimated_cost') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Prioritas</label>
        <select name="priority" class="form-select @error('priority') is-invalid @enderror">
            @foreach (['rendah', 'sedang', 'tinggi'] as $p)
                <option value="{{ $p }}" @selected(old('priority', $place->priority ?? 'sedang') == $p)>{{ ucfirst($p) }}</option>
            @endforeach
        </select>
        @error('priority') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-select @error('status') is-invalid @enderror">
            @foreach (['wishlist', 'dikunjungi'] as $s)
                <option value="{{ $s }}" @selected(old('status', $place->status ?? 'wishlist') == $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<button class="btn btn-success">Simpan</button>
<a href="{{ route('places.index') }}" class="btn btn-secondary">Batal</a>