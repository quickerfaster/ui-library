<?php

namespace QuickerFaster\UILibrary\Widgets;

use QuickerFaster\UILibrary\Models\Announcement;
use Illuminate\Support\Facades\Auth;

class AnnouncementsWidgetProcessor
{
    public function process(array $definition): array
    {
        $limit = $definition['limit'] ?? 5;
        $userId = Auth::id();

        $query = Announcement::active();

        $announcements = $query->get()->filter(function ($a) use ($userId) {
            // Check if dismissed
            if ($userId && $a->isDismissedBy($userId)) {
                return false;
            }

            // Check role targeting (stored as comma-separated string)
            $roles = $a->target_roles;
            if (!empty($roles)) {
                $roleList = is_string($roles) ? array_filter(explode(',', $roles)) : (array) $roles;
                $user = Auth::user();
                if ($user && !empty($roleList) && !$user->hasAnyRole($roleList)) {
                    return false;
                }
            }

            // Check company targeting (single company ID or null for all)
            $targetCompanyId = $a->target_companies;
            if (!empty($targetCompanyId)) {
                $userCompanyId = session('current_company_id') ?? Auth::user()->company_id ?? null;
                if ($userCompanyId && (int) $userCompanyId !== (int) $targetCompanyId) {
                    return false;
                }
            }

            return true;
        })->take($limit);

        $items = [];
        foreach ($announcements as $announcement) {
            $severity = Announcement::SEVERITIES[$announcement->severity] ?? Announcement::SEVERITIES['info'];

            // Truncate content for preview
            $contentPreview = $announcement->content;
            if (mb_strlen($contentPreview) > 120) {
                $contentPreview = mb_substr($contentPreview, 0, 120) . '...';
            }

            $items[] = [
                'id'              => $announcement->id,
                'title'           => $announcement->title,
                'content'         => $announcement->content,
                'content_preview' => $contentPreview,
                'link_url'        => $announcement->link_url,
                'source'          => $announcement->source ?? 'local',
                'is_mandatory'    => $announcement->is_mandatory ?? false,
                'severity'        => $announcement->severity,
                'severity_label'  => $severity['label'],
                'severity_color'  => $severity['color'],
                'severity_icon'   => $severity['icon'],
                'created_at'      => $announcement->created_at ? $announcement->created_at->diffForHumans() : '',
            ];
        }

        return [
            'type'        => 'announcements',
            'title'       => $definition['title'] ?? 'Company Announcements',
            'icon'        => $definition['icon'] ?? 'fas fa-bullhorn',
            'color'       => $definition['color'] ?? 'primary',
            'width'       => $definition['width'] ?? 6,
            'limit'       => $limit,
            'items'       => $items,
            'empty_text'  => $definition['empty_text'] ?? 'No announcements at this time.',
        ];
    }
}
