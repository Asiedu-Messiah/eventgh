@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-2 sidebar py-4 px-3">
            <div class="fw-semibold text-uppercase small text-muted mb-3">@yield('sidebar-title', 'Dashboard')</div>
            @yield('sidebar')
        </div>
        <div class="col-lg-10 py-4">
            @yield('dashboard-content')
        </div>
    </div>
</div>
@endsection
