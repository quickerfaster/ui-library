@php
use QuickerFaster\UILibrary\Models\Announcement;
use Illuminate\Support\Facades\Auth;

$userId = Auth::id();
if (!$userId) { return; }

$announcements = Announcement::active()->get()->filter(function ($a) use ($userId) {
    // Check if dismissed
    if ($a->isDismissedBy($userId)) return false;

    // Check role targeting (stored as comma-separated string)
    $roles = $a->target_roles;
    if (!empty($roles)) {
        $roleList = is_string($roles) ? array_filter(explode(',', $roles)) : (array) $roles;
        $user = Auth::user();
        if ($user && !empty($roleList) && !$user->hasAnyRole($roleList)) return false;
    }

    // Check company targeting (single company ID or null for all)
    // Uses session('current_company_id') which is set by the company switcher
    $targetCompanyId = $a->target_companies;
    if (!empty($targetCompanyId)) {
        $userCompanyId = session('current_company_id') ?? Auth::user()->company_id ?? null;
        if ($userCompanyId && (int) $userCompanyId !== (int) $targetCompanyId) return false;
    }

    return true;
});
@endphp

@foreach ($announcements as $announcement)
    @php
        $severity = Announcement::SEVERITIES[$announcement->severity] ?? Announcement::SEVERITIES['info'];
    @endphp
    <div class="announcement-banner alert alert-{{ $severity['color'] }} mt-3 rounded-0 mb-0 py-2 px-3 d-flex align-items-center justify-content-between border-0"
         style="border-bottom: 1px solid rgba(0,0,0,0.05);"
         data-announcement-id="{{ $announcement->id }}">
        <div class="d-flex align-items-center">
            <i class="{{ $severity['icon'] }} me-2 opacity-75"></i>
            <span>
                @if(($announcement->source ?? 'local') === 'platform')
                    <span class="badge bg-secondary me-1" style="font-size: 0.65rem;">From QuickHR</span>
                @endif
                <strong>{{ $announcement->title }}:</strong>
                {{ $announcement->content }}
                @if($announcement->link_url)
                    <a href="{{ $announcement->link_url }}" class="ms-1 text-decoration-none fw-bold" target="_blank" rel="noopener noreferrer">→</a>
                @endif
            </span>
        </div>
        @unless($announcement->is_mandatory ?? false)
        <button type="button" class="btn btn-sm btn-link text-dark opacity-50 p-0 ms-2"
                onclick="dismissAnnouncement({{ $announcement->id }}, this.closest('.announcement-banner'))"
                title="Dismiss">
            <i class="fas fa-times"></i>
        </button>
        @endunless
    </div>
@endforeach

@if ($announcements->isNotEmpty())
<script>
function dismissAnnouncement(id, el) {
    el.style.transition = 'opacity 0.2s, max-height 0.3s';
    el.style.opacity = '0';
    el.style.maxHeight = '0';
    el.style.overflow = 'hidden';
    setTimeout(() => el.remove(), 300);

    fetch('{{ url("/announcements") }}/' + id + '/dismiss', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
        }
    });
}
</script>
@endif
