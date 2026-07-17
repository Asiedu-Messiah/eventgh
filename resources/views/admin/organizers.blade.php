@extends('layouts.dashboard')

@section('sidebar-title', 'Admin')
@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('dashboard-content')
    <h4 class="fw-bold mb-4">Organizer Verification</h4>

    <h6 class="fw-semibold mb-2">Pending ({{ $pending->count() }})</h6>
    <div class="card stat-card p-4 mb-4">
        <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Organization</th><th>Contact</th><th>Phone</th><th></th></tr></thead>
            <tbody>
            @forelse ($pending as $organizer)
                <tr>
                    <td>{{ $organizer->organization_name }}</td>
                    <td>{{ $organizer->user->name }} ({{ $organizer->user->email }})</td>
                    <td>{{ $organizer->phone }}</td>
                    <td class="text-end">
                        <button type="button" class="btn btn-sm btn-outline-brand" data-bs-toggle="modal" data-bs-target="#edit-organizer-{{ $organizer->id }}">Edit</button>
                        <form method="POST" action="{{ route('admin.organizers.verify', $organizer) }}" class="d-inline">
                            @csrf<button class="btn btn-sm btn-success">Verify</button>
                        </form>
                        <form method="POST" action="{{ route('admin.organizers.reject', $organizer) }}" class="d-inline" data-confirm="Reject {{ $organizer->organization_name }}'s application?">
                            @csrf<button class="btn btn-sm btn-outline-danger">Reject</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-muted">No pending applications.</td></tr>
            @endforelse
            </tbody>
        </table>
        </div>
    </div>

    <h6 class="fw-semibold mb-2">Verified ({{ $verified->count() }})</h6>
    <div class="card stat-card p-4">
        <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Organization</th><th>Contact</th><th>Verified since</th><th></th></tr></thead>
            <tbody>
            @foreach ($verified as $organizer)
                <tr>
                    <td>{{ $organizer->organization_name }}</td>
                    <td>{{ $organizer->user->name }}</td>
                    <td>{{ $organizer->verified_at?->format('M j, Y') }}</td>
                    <td class="text-end">
                        <button type="button" class="btn btn-sm btn-outline-brand" data-bs-toggle="modal" data-bs-target="#edit-organizer-{{ $organizer->id }}">Edit</button>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        </div>
    </div>

    {{-- Edit modals (one per organizer, shared markup for pending + verified) --}}
    @foreach ($pending->concat($verified) as $organizer)
        <div class="modal fade" id="edit-organizer-{{ $organizer->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form method="POST" action="{{ route('admin.organizers.update', $organizer) }}">
                        @csrf
                        @method('PUT')
                        <div class="modal-header">
                            <h5 class="modal-title">Edit {{ $organizer->organization_name }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label small">Organization name</label>
                                <input type="text" name="organization_name" class="form-control" value="{{ $organizer->organization_name }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small">Phone</label>
                                <input type="text" name="phone" class="form-control" value="{{ $organizer->phone }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small">MoMo number</label>
                                <input type="text" name="momo_number" class="form-control" value="{{ $organizer->momo_number }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small">Bio</label>
                                <textarea name="bio" class="form-control" rows="3">{{ $organizer->bio }}</textarea>
                            </div>
                            <div class="mb-1">
                                <label class="form-label small">Verification status</label>
                                <select name="verified_status" class="form-select">
                                    @foreach (['pending' => 'Pending', 'verified' => 'Verified', 'rejected' => 'Rejected'] as $val => $label)
                                        <option value="{{ $val }}" @selected($organizer->verified_status === $val)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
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
