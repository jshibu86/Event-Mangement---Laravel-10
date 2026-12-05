<style>
    .profile-menu .list-group-item{background:var(--card);color:var(--ink);border-color:var(--line)}
    .profile-menu .list-group-item.active{background:#6b2e92;border-color:#6b2e92;color:#fff}
</style>

<div class="list-group profile-menu">
    <a href="{{ route('profile.edit') }}"
       class="list-group-item list-group-item-action {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
        <i class="bi bi-person"></i> Profile
    </a>
    <a href="{{ route('profile.security') }}"
       class="list-group-item list-group-item-action {{ request()->routeIs('profile.security') ? 'active' : '' }}">
        <i class="bi bi-shield-lock"></i> Security
    </a>
</div>