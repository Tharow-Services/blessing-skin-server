<?php

namespace App\Services;

use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class Option
{
    protected $items;

    /**
     * @throws FileNotFoundException
     */
    public function __construct(Filesystem $filesystem)
    {
        $cachePath = storage_path('options.php');
        if ($filesystem->exists($cachePath)) {
            $this->items = collect($filesystem->getRequire($cachePath));

            return;
        }

        if (!file_exists(storage_path('install.lock')) || app()->runningUnitTests()) {
            $this->items = collect();
            return;
        }

        $this->items = DB::table('options')->get(['option_name', 'option_value'])->mapWithKeys(
            fn ($item) => [$item->option_name => $item->option_value]
        );
    }

    public function get($key, $default = null, $raw = false): mixed
    {
        if (!$this->items->has($key) && Arr::has(config('options'), $key)) {
            $this->set($key, config("options.$key"));
        }

        $value = $this->items->get($key, $default);
        if ($raw) {
            return $value;
        }

        return match (strtolower($value)) {
            'true', '(true)' => true,
            'false', '(false)' => false,
            'null', '(null)' => null,
            default => $value,
        };
    }

    public function set($key, $value = null): void
    {
        if (is_array($key)) {
            foreach ($key as $k => $v) {
                $this->set($k, $v);
            }
        } else {
            $this->items->put($key, $value);

            DB::table('options')->updateOrInsert(
                ['option_name' => $key],
                ['option_value' => $value]
            );
        }
    }

    public function all(): array
    {
        return $this->items->all();
    }
}
