<?php

namespace App\Models\Concerns;

use App\Services\ActivityLogger;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

trait LogsActivity
{
    public static function bootLogsActivity(): void
    {
        static::created(function (Model $model) {
            ActivityLogger::log('created', $model->logModuleName(), $model, [], $model->attributesToArray());
        });

        static::updated(function (Model $model) {
            $changes = collect($model->getChanges())->except(['updated_at'])->toArray();

            if (empty($changes)) {
                return;
            }

            $old = collect($model->getOriginal())->only(array_keys($changes))->toArray();

            ActivityLogger::log('updated', $model->logModuleName(), $model, $old, $changes);
        });

        static::deleted(function (Model $model) {
            ActivityLogger::log('deleted', $model->logModuleName(), $model, $model->attributesToArray());
        });
    }

    public function logModuleName(): string
    {
        return Str::snake(Str::plural(class_basename($this)));
    }
}
