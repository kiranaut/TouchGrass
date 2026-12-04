<div class="mb-3">
    <label class="form-label">Tempat Wisata</label>
    <select name="place_id" class="form-select @error('place_id') is-invalid @enderror">
        <option value="">-- Pilih --</option>
        @foreach ($places as $place)
            <option value="{{ $place->id }}" @selected(old('place_id', $item->place_id ?? '') == $place->id)>{{ $place->name }}</option>
        @endforeach
    </select>
    @error('place_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="row">
    <div class="col-md-8 mb-3">
        <label class="form-label">Nama Barang</label>
        <input type="text" name="item_name" class="form-control @error('item_name') is-invalid @enderror"
               value="{{ old('item_name', $item->item_name ?? '') }}">
        @error('item_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Jumlah</label>
        <input type="number" name="quantity" min="1" class="form-control @error('quantity') is-invalid @enderror"
               value="{{ old('quantity', $item->quantity ?? 1) }}">
        @error('quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
<div class="form-check mb-3">
    <input type="checkbox" name="is_packed" value="1" class="form-check-input" id="is_packed"
           @checked(old('is_packed', $item->is_packed ?? false))>
    <label class="form-check-label" for="is_packed">Sudah dikemas</label>
</div>
<button class="btn btn-success">Simpan</button>
<a href="{{ route('packing-items.index') }}" class="btn btn-secondary">Batal</a>