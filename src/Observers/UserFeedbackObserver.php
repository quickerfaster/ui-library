<?php

namespace QuickerFaster\UILibrary\Observers;

use QuickerFaster\UILibrary\Models\UserFeedback;
use QuickerFaster\UILibrary\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

class UserFeedbackObserver
{
    /**
     * Notify developer of new app issues and suggestions via email and Slack.
     */
    public function created(UserFeedback $feedback): void
    {
        // Only notify for app-related categories
        if (!in_array($feedback->category, ['issue', 'suggestion'])) {
            return;
        }

        $emoji = $feedback->category === 'issue' ? '🐛' : '💡';
        $label = $feedback->category === 'issue' ? 'New Issue' : 'New Suggestion';
        $adminUrl = url('/admin/user-feedback');

        // 1. Email notification
        $devEmail = config('ui-library.developer_email');
        if ($devEmail) {
            try {
                Mail::raw(
                    "{$emoji} {$label}: \"{$feedback->subject}\"\n\n" .
                    "Description: {$feedback->description}\n\n" .
                    "View in admin: {$adminUrl}",
                    function ($message) use ($devEmail, $label, $feedback) {
                        $message->to($devEmail)
                            ->subject("{$label}: {$feedback->subject}");
                    }
                );
            } catch (\Exception $e) {
                \Log::warning('UserFeedbackObserver: failed to send email', [
                    'error' => $e->getMessage(),
                ]);
            }
        }

        // 2. Slack webhook notification
        $slackWebhook = config('ui-library.slack_feedback_webhook');
        if ($slackWebhook) {
            try {
                Http::post($slackWebhook, [
                    'text' => "{$emoji} *{$label}*: \"{$feedback->subject}\"\n" .
                              ">{$feedback->description}\n" .
                              "<{$adminUrl}|View in Admin>",
                ]);
            } catch (\Exception $e) {
                \Log::warning('UserFeedbackObserver: failed to send Slack notification', [
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }

    /**
     * Auto-set resolved_by and resolved_at when status changes to resolved.
     */
    public function updating(UserFeedback $feedback): void
    {
        $originalStatus = $feedback->getOriginal('status');

        // Track who resolved it and when
        if ($feedback->status === 'resolved' && $originalStatus !== 'resolved') {
            $feedback->resolved_by = Auth::id();
            $feedback->resolved_at = now();
        }

        // Clear resolution data if moved back from resolved
        if ($originalStatus === 'resolved' && $feedback->status !== 'resolved') {
            $feedback->resolved_by = null;
            $feedback->resolved_at = null;
        }
    }

    /**
     * After updating, notify non-anonymous users when their feedback is resolved.
     */
    public function updated(UserFeedback $feedback): void
    {
        $originalStatus = $feedback->getOriginal('status');

        if ($feedback->status !== 'resolved'
            || $originalStatus === 'resolved'
            || $feedback->is_anonymous
            || !$feedback->user_id
        ) {
            return;
        }

        $userModel = config('ui-library.user.model', 'App\\Models\\User');

        Notification::create([
            'notifiable_type' => $userModel,
            'notifiable_id'   => $feedback->user_id,
            'type'            => 'feedback_resolved',
            'channel'         => 'database',
            'subject'         => 'Feedback Resolved',
            'body'            => "Your feedback '{$feedback->subject}' has been resolved. Thank you for helping us improve.",
            'data'            => json_encode([
                'feedback_id' => $feedback->id,
                'category'    => $feedback->category,
                'subject'     => $feedback->subject,
            ]),
            'status'          => 'unread',
        ]);
    }
}
