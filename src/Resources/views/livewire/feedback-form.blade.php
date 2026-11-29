<div>
    @if ($submitted)
        <div class="text-center py-4">
            <div class="mb-3">
                <i class="fas fa-check-circle text-success" style="font-size: 3rem;"></i>
            </div>
            <h5 class="fw-bold">Thank You!</h5>
            <p class="text-muted mb-0">
                Your feedback has been submitted successfully.
                @if ($isAnonymous)
                    <br><small>Submitted anonymously — your identity is hidden.</small>
                @endif
            </p>
        </div>
    @else
        <div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Category</label>
                <select class="form-select @error('category') is-invalid @enderror" wire:model="category">
                    <option value="">Select a category...</option>
                    <option value="issue">🐛 Report Issue</option>
                    <option value="suggestion">💡 Suggest Feature</option>
                    <option value="question">❓ Ask Question</option>
                    <option value="complaint">⚠️ File Complaint</option>
                </select>
                @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Subject</label>
                <input type="text" class="form-control @error('subject') is-invalid @enderror"
                    wire:model="subject" placeholder="Brief summary of your feedback...">
                @error('subject') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Description</label>
                <textarea class="form-control @error('description') is-invalid @enderror" rows="4"
                    wire:model="description" placeholder="Please provide details..."></textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <small class="text-muted">{{ strlen($description) }}/2000 characters</small>
            </div>

            <div class="mb-3">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" wire:model="isAnonymous" id="fbAnonymous">
                    <label class="form-check-label" for="fbAnonymous">
                        <strong>Submit anonymously</strong>
                        <br>
                        <small class="text-muted">
                            Your name will not be attached to this feedback.
                            Recommended for complaints and sensitive issues.
                        </small>
                    </label>
                </div>
            </div>

            <div class="d-grid">
                <button type="button" class="btn btn-primary" wire:click="submit" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="submit">Submit Feedback</span>
                    <span wire:loading wire:target="submit">
                        <i class="fas fa-spinner fa-spin me-1"></i> Submitting...
                    </span>
                </button>
            </div>
        </div>
    @endif
</div>
