@php($newMessages = \App\Models\SiteContactMessage::where('status', 'new')->count())

<style>
    .site-menu .list-group-item{background:var(--card);color:var(--ink);border-color:var(--line)}
    .site-menu .list-group-item.active{background:#6b2e92;border-color:#6b2e92;color:#fff}
</style>

<div class="list-group site-menu mb-3">
    <a href="{{ route('website.content.edit') }}"
       class="list-group-item list-group-item-action {{ request()->routeIs('website.content.*') ? 'active' : '' }}">
        <i class="bi bi-layout-text-window"></i> Page content
    </a>
    <a href="{{ route('website.services.index') }}"
       class="list-group-item list-group-item-action {{ request()->routeIs('website.services.*') ? 'active' : '' }}">
        <i class="bi bi-stars"></i> Services
    </a>
    <a href="{{ route('website.events.index') }}"
       class="list-group-item list-group-item-action {{ request()->routeIs('website.events.*') ? 'active' : '' }}">
        <i class="bi bi-images"></i> Previous events
    </a>
    <a href="{{ route('website.reviews.index') }}"
       class="list-group-item list-group-item-action {{ request()->routeIs('website.reviews.*') ? 'active' : '' }}">
        <i class="bi bi-chat-heart"></i> Reviews
    </a>
    <a href="{{ route('website.messages.index') }}"
       class="list-group-item list-group-item-action d-flex justify-content-between align-items-center {{ request()->routeIs('website.messages.*') ? 'active' : '' }}">
        <span><i class="bi bi-envelope"></i> Messages</span>
        @if ($newMessages > 0)
            <span class="badge text-bg-danger rounded-pill">{{ $newMessages }}</span>
        @endif
    </a>
</div>

@if (config('site.public_url'))
    <a href="{{ config('site.public_url') }}" target="_blank" rel="noopener" class="btn btn-outline-secondary btn-sm w-100">
        <i class="bi bi-box-arrow-up-right"></i> Open the website
    </a>
@endif
