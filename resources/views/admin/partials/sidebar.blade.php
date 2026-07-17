<a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
<a href="{{ route('admin.organizers.index') }}" class="{{ request()->routeIs('admin.organizers.*') ? 'active' : '' }}"><i class="bi bi-person-check me-2"></i>Organizers</a>
<a href="{{ route('admin.events.index') }}" class="{{ request()->routeIs('admin.events.*') ? 'active' : '' }}"><i class="bi bi-calendar-event me-2"></i>All Events</a>
<a href="{{ route('admin.venues.index') }}" class="{{ request()->routeIs('admin.venues.*') ? 'active' : '' }}"><i class="bi bi-geo-alt me-2"></i>Venues</a>
<a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"><i class="bi bi-tags me-2"></i>Categories</a>
