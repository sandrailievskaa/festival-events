<div class="admin-sidebar__foot">
    <span class="admin-sidebar__foot-name">{{ auth()->user()->name }}</span>
    <form method="POST" action="{{ route('admin.logout') }}" class="d-grid">
        @csrf
        <button type="submit" class="btn btn-outline-light btn-sm">{{ __('Log out') }}</button>
    </form>
</div>
