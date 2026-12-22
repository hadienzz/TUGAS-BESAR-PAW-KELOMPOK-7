@csrf
<label>Nama menu <input name="name" value="{{ old('name', $food->name) }}" placeholder="Dada ayam panggang" maxlength="120" required></label>
<div class="field-grid">
    <label>Kategori
        <select name="category" required>
            @foreach (\App\Models\Food::CATEGORIES as $category)
                <option value="{{ $category }}" @selected(old('category', $food->category) === $category)>{{ $category }}</option>
            @endforeach
        </select>
    </label>
    <label>Harga (Rp) <input type="number" name="price" value="{{ old('price', $food->price) }}" placeholder="25000" min="1" max="10000000" step="1" required></label>
</div>
<label>Deskripsi (opsional) <textarea name="description" rows="3" maxlength="500" placeholder="Porsi, kandungan, dll">{{ old('description', $food->description) }}</textarea></label>
<label>Status
    <select name="is_available">
        <option value="1" @selected((bool) old('is_available', $food->is_available))>Tersedia</option>
        <option value="0" @selected(! (bool) old('is_available', $food->is_available))>Habis / nonaktif</option>
    </select>
</label>