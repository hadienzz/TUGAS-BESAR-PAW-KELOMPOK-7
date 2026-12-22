@csrf
<label>Nama paket <input name="name" value="{{ old('name', $package->name) }}" placeholder="Bulanan" maxlength="120" required></label>
<div class="field-grid">
    <label>Durasi (hari) <input type="number" name="duration_days" value="{{ old('duration_days', $package->duration_days) }}" placeholder="30" min="1" max="3650" step="1" required></label>
    <label>Harga (Rp) <input type="number" name="price" value="{{ old('price', $package->price) }}" placeholder="150000" min="1" max="1000000000" step="1" required></label>
</div>
<label>Status paket
    <select name="is_available">
        <option value="1" @selected((bool) old('is_available', $package->is_available))>Tersedia</option>
        <option value="0" @selected(! (bool) old('is_available', $package->is_available))>Nonaktif</option>
    </select>
</label>
