@extends('layouts.dashboard')

@section('sidebar-title', 'Admin')
@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('dashboard-content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">Categories</h4>
        <button type="button" class="btn btn-brand" data-bs-toggle="modal" data-bs-target="#new-category">+ New Category</button>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif

    <div class="card stat-card p-4">
        <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Icon</th><th>Name</th><th>Slug</th><th>Events</th><th></th></tr></thead>
            <tbody>
            @forelse ($categories as $category)
                <tr>
                    <td><i class="bi {{ $category->icon ?: 'bi-tag' }} fs-5 text-brand"></i></td>
                    <td>{{ $category->name }}</td>
                    <td class="font-monospace small text-muted">{{ $category->slug }}</td>
                    <td>{{ $category->events_count }}</td>
                    <td class="text-end">
                        <button type="button" class="btn btn-sm btn-outline-brand" data-bs-toggle="modal" data-bs-target="#edit-category-{{ $category->id }}">Edit</button>
                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="d-inline" data-confirm="Delete category &quot;{{ $category->name }}&quot;?">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" {{ $category->events_count ? 'disabled title=Cannot delete a category with events' : '' }}>Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-muted">No categories yet.</td></tr>
            @endforelse
            </tbody>
        </table>
        </div>
    </div>

    {{-- New category modal --}}
    <div class="modal fade" id="new-category" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ route('admin.categories.store') }}">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">New Category</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        @include('admin.categories.partials.fields')
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-brand">Create category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Edit modals --}}
    @foreach ($categories as $category)
        <div class="modal fade" id="edit-category-{{ $category->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form method="POST" action="{{ route('admin.categories.update', $category) }}">
                        @csrf @method('PUT')
                        <div class="modal-header">
                            <h5 class="modal-title">Edit {{ $category->name }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            @include('admin.categories.partials.fields', ['category' => $category])
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-brand">Save changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
@endsection
