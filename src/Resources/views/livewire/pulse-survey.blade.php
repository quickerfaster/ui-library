<div class="card border-0 shadow-sm">
    <div class="card-body text-center py-4">
        @if ($submitted)
            <div class="mb-2">
                <i class="fas fa-heart text-danger fa-2x"></i>
            </div>
            <p class="text-muted mb-0 fw-semibold">Thanks for your feedback!</p>
        @elseif (!$dismissed)
            <h6 class="fw-bold mb-3">{{ $question }}</h6>
            <div class="d-flex justify-content-center gap-3 mb-3">
                @foreach ($options as $option)
                    <button type="button"
                        wire:click="respond('{{ $option['value'] }}', '{{ $option['emoji'] }}')"
                        class="btn btn-outline-secondary btn-lg px-3 py-2 border-0"
                        style="font-size: 1.8rem; transition: transform 0.15s;"
                        onmouseover="this.style.transform='scale(1.3)'"
                        onmouseout="this.style.transform='scale(1)'"
                        title="{{ $option['label'] }}">
                        {{ $option['emoji'] }}
                    </button>
                @endforeach
            </div>
            <button type="button" wire:click="dismiss"
                class="btn btn-sm btn-link text-muted">
                Dismiss
            </button>
        @endif
    </div>
</div>
