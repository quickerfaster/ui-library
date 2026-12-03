<?php

namespace QuickerFaster\UILibrary\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use QuickerFaster\UILibrary\Models\GlobalAnnouncement;

class SyncGlobalAnnouncement implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        protected GlobalAnnouncement $announcement,
        protected string $clientDatabase,
    ) {}

    public function handle(): void
    {
        // Phase 1: sync to default database (single-database mode).
        // Phase 2: use $this->clientDatabase to target specific client DBs.
        $connection = $this->clientDatabase
            ? $this->resolveConnection()
            : config('database.default');

        DB::connection($connection)->table('announcements')->updateOrInsert(
            ['platform_announcement_id' => $this->announcement->id],
            [
                'source'                    => 'platform',
                'platform_announcement_id'  => $this->announcement->id,
                'title'                     => $this->announcement->title,
                'content'                   => $this->announcement->content,
                'link_url'                  => $this->announcement->link_url,
                'severity'                  => $this->announcement->severity,
                'is_active'                 => $this->announcement->is_active,
                'is_mandatory'              => $this->announcement->is_mandatory,
                'starts_at'                 => $this->announcement->starts_at,
                'ends_at'                   => $this->announcement->ends_at,
                'created_at'                => $this->announcement->created_at,
                'updated_at'                => now(),
            ]
        );
    }

    /**
     * Resolve the client database connection dynamically.
     * Phase 2: configure a dedicated connection using the client database name.
     */
    protected function resolveConnection(): string
    {
        // Copy the default connection config and override only the database name.
        // This preserves driver, host, port, username, password, etc.
        $default = config('database.connections.' . config('database.default'));
        $default['database'] = $this->clientDatabase;
        config(['database.connections.client_sync' => $default]);

        return 'client_sync';
    }
}
