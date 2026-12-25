<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class ProtectJournalImages extends Command
{
    protected $signature = 'journal:protect-images';
    protected $description = 'Move existing journal uploads to private storage without changing entry paths';

    public function handle(): int
    {
        $public = Storage::disk('public');
        $private = Storage::disk('local');
        $count = 0;

        foreach ($public->allFiles('entries') as $path) {
            $source = $public->path($path);
            $digest = hash_file('sha256', $source);
            if (!$private->exists($path)) {
                $stream = fopen($source, 'rb');
                try {
                    if (!$private->put($path, $stream)) {
                        throw new \RuntimeException("Could not copy $path.");
                    }
                } finally {
                    fclose($stream);
                }
            }

            if (!$digest || hash_file('sha256', $private->path($path)) !== $digest) {
                $this->error("Private copy differs for $path. Both copies retained.");
                return self::FAILURE;
            }
            if (!$public->delete($path)) {
                $this->error("Could not remove the verified public copy of $path.");
                return self::FAILURE;
            }
            $count++;
        }

        $this->info("Protected $count journal images.");
        return self::SUCCESS;
    }
}
