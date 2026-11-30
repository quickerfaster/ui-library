@php
use QuickerFaster\UILibrary\Models\WhatsNewItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

$userId = Auth::id();
if (!$userId) { return; }

// Determine the current app version — must be explicitly set in config
$currentVersion = config('app.whats_new_version');
if (empty($currentVersion)) { return; }

// Check if user has already seen this version
$hasSeen = DB::table('whats_new_user_seen')
    ->where('user_id', $userId)
    ->where('version', $currentVersion)
    ->exists();

if ($hasSeen) { return; }

// Fetch active items for the current version, scoped to current company
$currentCompanyId = session('current_company_id') ?? Auth::user()->company_id ?? null;
$items = WhatsNewItem::active()->forVersion($currentVersion)->ordered()
    ->where(function ($q) use ($currentCompanyId) {
        // Show items with no company (all companies) OR matching the current company
        $q->whereNull('company_id');
        if ($currentCompanyId) {
            $q->orWhere('company_id', $currentCompanyId);
        }
    })
    ->get();

if ($items->isEmpty()) { return; }
@endphp

<div class="modal fade" id="whatsNewModal" tabindex="-1" aria-labelledby="whatsNewModalLabel" aria-hidden="true"
     data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-gradient-primary text-white border-0 rounded-top-4 px-4 py-3">
                <h5 class="modal-title fw-bolder d-flex align-items-center" id="whatsNewModalLabel">
                    <i class="fas fa-gift me-2"></i> What's New in v{{ $currentVersion }}
                </h5>
            </div>
            <div class="modal-body px-4 py-4">
                <div class="row g-3">
                    @foreach($items as $item)
                        <div class="col-12">
                            <div class="d-flex align-items-start p-3 bg-light rounded-3">
                                @if($item->icon)
                                    <div class="icon-shape icon-sm rounded-3 bg-gradient-primary text-white d-flex align-items-center justify-content-center me-3 flex-shrink-0"
                                         style="width: 40px; height: 40px;">
                                        <i class="fa-solid {{ $item->icon }}"></i>
                                    </div>
                                @endif
                                <div>
                                    <h6 class="fw-bolder mb-1">{{ $item->title }}</h6>
                                    <p class="text-sm text-secondary mb-0">{{ $item->description }}</p>
                                    @if($item->link_url)
                                        <a href="{{ $item->link_url }}" class="text-xs text-primary text-decoration-none fw-bold mt-1 d-inline-block" target="_blank" rel="noopener noreferrer">Try it →</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="modal-footer border-0 px-4 pb-4 pt-0">
                <button type="button" class="btn bg-gradient-primary rounded-pill px-4"
                        onclick="dismissWhatsNew('{{ $currentVersion }}')">
                    <i class="fas fa-check me-1"></i> Got it!
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var modalEl = document.getElementById('whatsNewModal');
    if (modalEl) {
        var modal = new bootstrap.Modal(modalEl, {
            backdrop: 'static',
            keyboard: false
        });
        modal.show();
    }
});

function dismissWhatsNew(version) {
    fetch('{{ url("/whats-new/dismiss") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ version: version })
    }).then(function () {
        var modalEl = document.getElementById('whatsNewModal');
        if (modalEl) {
            var modal = bootstrap.Modal.getInstance(modalEl);
            if (modal) modal.hide();
            // Remove backdrop
            document.querySelectorAll('.modal-backdrop').forEach(function (el) { el.remove(); });
            document.body.classList.remove('modal-open');
            document.body.style.removeProperty('overflow');
            document.body.style.removeProperty('padding-right');
        }
    });
}
</script>
