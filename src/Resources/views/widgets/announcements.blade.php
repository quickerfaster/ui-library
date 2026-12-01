@props(['data'])

@php
    ob_start();
@endphp

<div class="card-body p-3 p-lg-4">
    @if(empty($data['items']))
        <div class="text-center text-muted py-4">
            <i class="fas fa-bullhorn fa-2x mb-2 opacity-50"></i>
            <p class="mb-0">{{ $data['empty_text'] ?? 'No announcements at this time.' }}</p>
        </div>
    @else
        <div class="list-group list-group-flush" style="max-height: 360px; overflow-y: auto;">
            @foreach($data['items'] as $item)
                <div class="list-group-item border-0 px-0 py-2 announcement-widget-item"
                     data-announcement-id="{{ $item['id'] }}">
                    <div class="d-flex align-items-start">
                        {{-- Severity badge --}}
                        <span class="badge bg-{{ $item['severity_color'] }} me-2 mt-1 flex-shrink-0"
                              title="{{ $item['severity_label'] }}">
                            @switch($item['severity'])
                                @case('critical')
                                    🔴
                                    @break
                                @case('warning')
                                    🟡
                                    @break
                                @case('success')
                                    🟢
                                    @break
                                @default
                                    🔵
                            @endswitch
                        </span>

                        {{-- Content --}}
                        <div class="flex-grow-1 min-width-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="mb-0 text-sm fw-bolder text-body text-truncate">
                                    @if(!empty($item['source']) && $item['source'] === 'platform')
                                        <span class="badge bg-secondary me-1" style="font-size: 0.6rem;">QuickHR</span>
                                    @endif
                                    @if(!empty($item['link_url']))
                                        <a href="{{ $item['link_url'] }}" class="text-body text-decoration-none" target="_blank" rel="noopener noreferrer">{{ $item['title'] }} →</a>
                                    @else
                                        {{ $item['title'] }}
                                    @endif
                                </h6>
                                @if(empty($item['is_mandatory']))
                                <button type="button"
                                        class="btn btn-sm btn-link text-secondary p-0 ms-2 flex-shrink-0"
                                        onclick="dismissAnnouncementWidget({{ $item['id'] }}, this.closest('.announcement-widget-item'))"
                                        title="Dismiss">
                                    <i class="fas fa-times fa-xs"></i>
                                </button>
                                @endif
                            </div>
                            <p class="text-xs text-secondary mb-0 mt-1">
                                {{ $item['content_preview'] }}
                            </p>
                            @if($item['created_at'])
                                <small class="text-muted opacity-75">{{ $item['created_at'] }}</small>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

@php
    $body = ob_get_clean();
@endphp

@include('qf::widgets.partials.card', [
    'data' => $data,
    'body' => $body,
    'header' => [
        'title' => $data['title'],
        'icon' => $data['icon'] ?? null,
        'color' => $data['color'],
        'description' => $data['description'] ?? null,
    ],
])

@if(!empty($data['items']))
<script>
function dismissAnnouncementWidget(id, el) {
    el.style.transition = 'opacity 0.2s, max-height 0.3s';
    el.style.opacity = '0';
    el.style.maxHeight = '0';
    el.style.overflow = 'hidden';
    el.style.padding = '0';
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
