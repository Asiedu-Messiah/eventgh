@php $category ??= null; @endphp
<div class="mb-3">
    <label class="form-label small">Category name</label>
    <input type="text" name="name" class="form-control" value="{{ $category->name ?? '' }}" required>
</div>
<div class="mb-1">
    <label class="form-label small">Icon</label>
    <input type="text" name="icon" class="form-control" placeholder="e.g. bi-music-note-beamed" value="{{ $category->icon ?? '' }}">
    <div class="form-text">Any <a href="https://icons.getbootstrap.com" target="_blank">Bootstrap Icons</a> class name.</div>
</div>
