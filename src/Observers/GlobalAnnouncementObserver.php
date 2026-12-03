<?php

namespace QuickerFaster\UILibrary\Observers;

use QuickerFaster\UILibrary\Jobs\SyncGlobalAnnouncement;
use QuickerFaster\UILibrary\Models\GlobalAnnouncement;

class GlobalAnnouncementObserver
{
    /**
     * When a global announcement is created, sync it to all client databases.
     */
    public function created(GlobalAnnouncement $announcement): void
    {
        $this->dispatchSync($announcement);
    }

    /**
     * When a global announcement is updated, re-sync it to all client databases.
     */
    public function updated(GlobalAnnouncement $announcement): void
    {
        $this->dispatchSync($announcement);
    }

    /**
     * Dispatch sync jobs for each target client database.
     *
     * If no clients table exists yet (Phase 1), sync to the default
     * database connection so the feature is testable immediately.
     */
    protected function dispatchSync(GlobalAnnouncement $announcement): void
    {
        $targetIds = $announcement->target_client_ids;

        // If specific clients are targeted, sync only to those
        if (!empty($targetIds) && is_array($targetIds)) {
            // TODO Phase 2: resolve client database names from clients table
            // For now, sync to default connection
            SyncGlobalAnnouncement::dispatch($announcement, config('database.connections.mysql.database'));
            return;
        }

        // No specific targets = sync to all clients
        // TODO Phase 2: query clients table for all active client databases
        // For now, sync to default connection
        SyncGlobalAnnouncement::dispatch($announcement, config('database.connections.mysql.database'));
    }
}
