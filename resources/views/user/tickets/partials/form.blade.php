<div class="mb-3">
    <label class="form-label" for="title">Judul</label>
    <input class="form-control" id="title" name="title" value="{{ old('title', $ticket?->title) }}" required>
</div>
<div class="mb-3">
    <label class="form-label" for="category">Kategori</label>
    <input class="form-control" id="category" name="category" value="{{ old('category', $ticket?->category) }}" required>
</div>
<div class="mb-3">
    <label class="form-label" for="priority">Prioritas</label>
    <select class="form-select" id="priority" name="priority" required>
        @foreach (['low' => 'Low', 'medium' => 'Medium', 'high' => 'High'] as $value => $label)
            <option value="{{ $value }}" @selected(old('priority', $ticket?->priority ?? 'medium') === $value)>{{ $label }}</option>
        @endforeach
    </select>
</div>
<div class="mb-3">
    <label class="form-label" for="description">Deskripsi</label>
    <textarea class="form-control" id="description" name="description" rows="5" required>{{ old('description', $ticket?->description) }}</textarea>
</div>
