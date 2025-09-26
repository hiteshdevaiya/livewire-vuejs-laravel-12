<?php

namespace App\Traits;

trait HasCustomId
{
    public static function bootHasCustomId()
    {
        static::created(function ($model) {
            if (empty($model->custom_id)) {
                $model->custom_id = $model->generateCustomId($model->id);
                $model->saveQuietly();
            }
        });
    }

    public function generateCustomId($id): string
    {
        $prefix = defined(static::class . '::CUSTOM_ID_PREFIX')
            ? constant(static::class . '::CUSTOM_ID_PREFIX')
            : 'ID';
        // return $prefix . str_pad($id, 6, '0', STR_PAD_LEFT);
        return $prefix . $id;
    }
}
