<?php

namespace Gunreip\TranslationWorkbench\Generation;

use Illuminate\Cache\DatabaseStore;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\Cache;

final class ScanCacheMaintenance
{
    private function entries(bool $includeEvidence = false): ?Builder
    {
        $store = Cache::store()->getStore();
        if (! $store instanceof DatabaseStore) {
            return null;
        }
        $prefixes = ['workbench-ui-scan:'];
        if ($includeEvidence) {
            $prefixes[] = 'tw-verified-assigned-v1:';
            $prefixes[] = SourceReplacementGroups::EVIDENCE_PREFIX;
        }
        $table = config('cache.stores.'.config('cache.default').'.table', 'cache');

        return $store->getConnection()->table($table)
            ->where(function (Builder $query) use ($store, $prefixes) {
                foreach ($prefixes as $suffix) {
                    $prefix = $store->getPrefix().$suffix;
                    $query->orWhereRaw('substr("key", 1, ?) = ?', [mb_strlen($prefix), $prefix]);
                }
            });
    }

    public function summary(): array
    {
        $query = $this->entries();
        if ($query === null) {
            return ['supported' => false];
        }
        $now = time();

        return ['supported' => true,
            'entries' => (clone $query)->count(),
            'expired' => (clone $query)->where('expiration', '<=', $now)->count(),
            'bytes' => (int) (clone $query)->selectRaw('COALESCE(SUM(length(value)),0) AS bytes')->value('bytes'),
        ];
    }

    public function prune(): int
    {
        return $this->entries(includeEvidence: true)?->where('expiration', '<=', time())->delete() ?? 0;
    }
}
