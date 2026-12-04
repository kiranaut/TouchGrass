<div class="mb-3">
    <label class="form-label">Tempat Wisata</label>
    <select name="place_id" class="form-select @error('place_id') is-invalid @enderror">
        <option value="">-- Pilih --</option>
        @foreach ($places as $place)
            <option value="{{ $place->id }}" @selected(old('place_id', $visit->place_id ?? '') == $place->id)>{{ $place->name }}</option>
        @endforeach
    </select>
    @error('place_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Tanggal Kunjungan</label>
        <input type="date" name="visit_date" class="form-control @error('visit_date') is-invalid @enderror"
               value="{{ old('visit_date', isset($visit) ? $visit->visit_date->format('Y-m-d') : '') }}">
        @error('visit_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Rating (1-5)</label>
        <input type="number" name="rating" min="1" max="5" class="form-control @error('rating') is-invalid @enderror"
               value="{{ old('rating', $visit->rating ?? '') }}">
        @error('rating') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
<div class="mb-3">
    <label class="form-label">Catatan</label>
    <textarea name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $visit->notes ?? '') }}</textarea>
    @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<button class="btn btn-success">Simpan</button>
<a href="{{ route('visits.index') }}" class="btn btn-secondary">Batal</a>