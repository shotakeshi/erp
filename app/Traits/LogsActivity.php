<?php

namespace App\Traits;

use App\Enums\ActivityAction;
use App\Helpers\ActivityLogHelper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Arr;


trait LogsActivity
{
    protected static function bootLogsActivity(): void
    {
        static::created(function (Model $model) {
            ActivityLogHelper::log(ActivityAction::CREATE, $model::ACTIVITY_MODULE, $model);
        });

        static::updated(function (Model $model) {
            $after = Arr::except($model->getChanges(), $model->activityIgnoredAttributes());

            if ($after === []) {
                return;
            }

            ActivityLogHelper::log(ActivityAction::UPDATE, $model::ACTIVITY_MODULE, $model, [
                'before' => Arr::only($model->getPrevious(), array_keys($after)),
                'after' => $after,
            ]);
        });

        static::deleted(function (Model $model) {
            ActivityLogHelper::log(ActivityAction::DELETE, $model::ACTIVITY_MODULE, $model);
        });

        if (in_array(SoftDeletes::class, class_uses_recursive(static::class), true)) {
            static::restored(function (Model $model) {
                ActivityLogHelper::log(ActivityAction::RESTORE, $model::ACTIVITY_MODULE, $model);
            });
        }
    }

    protected function activityIgnoredAttributes(): array
    {
        return array_merge(
            ['updated_at', 'deleted_at'],
            $this->getHidden(),
            property_exists($this, 'activityIgnore') ? $this->activityIgnore : [],
        );
    }
}
