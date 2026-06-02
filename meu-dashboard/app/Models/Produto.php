<?php

namespace App\Models;

use App\Listeners\LogAudit;
use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    protected $fillable = [
        'nome',
        'preco',
        'estoque',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::created(function ($model) {
            (new LogAudit())->onCreated($model);
        });

        static::updated(function ($model) {
            (new LogAudit())->onUpdated($model);
        });

        static::deleted(function ($model) {
            (new LogAudit())->onDeleted($model);
        });
    }
}
