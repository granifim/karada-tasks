<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'status',
        'priority',
        'due_date',
        'karada_project',
        'karada_test_label',
        'importance_score',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected static function boot()
    {
        parent::boot();

        // Set default values on creation
        static::creating(function ($model) {
            $model->karada_test_label = 'KARADA_FULLSTACK_TEST';
            $model->importance_score = $model->priority * 20;
        });

        // Recalculate importance_score on update
        static::updating(function ($model) {
            $model->importance_score = $model->priority * 20;
            // Prevent changes to karada_test_label
            $model->karada_test_label = 'KARADA_FULLSTACK_TEST';
        });
    }
}
