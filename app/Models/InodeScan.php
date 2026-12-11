<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InodeScan extends Model
{
    protected $guarded = [];

    public function isActive(): bool
    {
        return in_array($this->status, ['queued', 'running'], true);
    }

    /** Folders and files together = inodes the scan found (+1 for the scanned folder itself). */
    public function getInodesAttribute(): int
    {
        return (int) ($this->total_files + $this->total_dirs + $this->total_links + 1);
    }

    public function getPercentAttribute(): int
    {
        if ($this->status === 'completed') {
            return 100;
        }

        return $this->dirs_found > 0 ? (int) min(99, floor($this->dirs_done * 100 / $this->dirs_found)) : 0;
    }
}
