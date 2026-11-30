<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Un visore Meta Quest.
 *
 * @property int $id
 * @property string $name
 * @property string $model 'quest3' o 'quest2'
 * @property bool $available
 * @property string|null $note
 */
#[Fillable(['name', 'model', 'available', 'note'])]
class Headset extends Model
{
    /** I modelli di visore della scuola, con il nome da mostrare. */
    public const MODELS = [
        'quest3' => 'Meta Quest 3',
        'quest2' => 'Meta Quest 2',
    ];

    public function modelName(): string
    {
        return self::MODELS[$this->model] ?? $this->model;
    }

    protected function casts(): array
    {
        return [
            'available' => 'boolean',
        ];
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    /**
     * Solo i visori funzionanti: Headset::available()->get()
     */
    public function scopeAvailable(Builder $query): void
    {
        $query->where('available', true);
    }
}
