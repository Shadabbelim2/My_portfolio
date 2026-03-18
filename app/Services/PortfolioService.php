<?php

namespace App\Services;

use App\Models\PortfolioEntry;

class PortfolioService
{
    public function get(): array
    {
        $defaults = config('portfolio');
        $entry = PortfolioEntry::query()->first();

        if (!$entry || !is_array($entry->data)) {
            return $defaults;
        }

        return $this->mergeDefaults($defaults, $entry->data);
    }

    public function save(array $data): PortfolioEntry
    {
        $defaults = config('portfolio');
        $merged = $this->mergeDefaults($defaults, $data);

        $entry = PortfolioEntry::query()->firstOrNew(['id' => 1]);
        $entry->data = $merged;
        $entry->save();

        return $entry;
    }

    private function mergeDefaults(array $defaults, array $data): array
    {
        foreach ($defaults as $key => $value) {
            if (!array_key_exists($key, $data)) {
                continue;
            }

            if (is_array($value) && is_array($data[$key])) {
                if ($this->isAssoc($value) || $this->isAssoc($data[$key])) {
                    $defaults[$key] = $this->mergeDefaults($value, $data[$key]);
                } else {
                    $defaults[$key] = $data[$key];
                }
            } else {
                $defaults[$key] = $data[$key];
            }
        }

        foreach ($data as $key => $value) {
            if (!array_key_exists($key, $defaults)) {
                $defaults[$key] = $value;
            }
        }

        return $defaults;
    }

    private function isAssoc(array $array): bool
    {
        if ($array === []) {
            return false;
        }

        return array_keys($array) !== range(0, count($array) - 1);
    }
}
