<?php

namespace App\Console\Commands;

use App\Models\Media;
use App\Services\ImageService;
use Illuminate\Console\Command;

class ImagesRegenerate extends Command
{
    protected $signature = 'images:regenerate {--dir= : Folder holding the original files (default database/seed-images)} {--copied : Only the photos copied by source:import}';

    protected $description = 'Re-encode Media images (up to 3840px, ImageService::QUALITY) from their original files, keeping the same paths. Photos copied by source:import come from storage/app/source-cache.';

    public function handle(ImageService $svc): int
    {
        $dir = $this->option('dir') ?: database_path('seed-images');
        $done = 0;
        foreach (Media::orderBy('id')->get() as $m) {
            // source:import keeps "src:YYYY/MM/file" as the original name and the downloaded file in storage/app/source-cache
            $copied = str_starts_with((string) $m->original_name, 'src:');
            if ($this->option('copied') && ! $copied) {
                continue;
            }
            $src = $copied ? storage_path('app/source-cache/'.substr($m->original_name, 4)) : $dir.'/'.$m->original_name;
            if (! is_file($src)) {
                $this->warn("Skipped {$m->path}: original {$m->original_name} not found (re-upload it in Admin > Media).");

                continue;
            }
            $svc->regenerate($m, $src);
            $this->info("Regenerated {$m->path} ({$m->fresh()->width}px)");
            $done++;
        }
        $this->info("Done: {$done} images re-encoded.");

        return self::SUCCESS;
    }
}
