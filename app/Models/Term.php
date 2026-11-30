<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * Un trimestre, con il suo orario delle pause.
 *
 * @property int $id
 * @property string $name
 * @property Carbon $starts_on
 * @property Carbon $ends_on
 */
#[Fillable(['name', 'starts_on', 'ends_on'])]
class Term extends Model
{
    protected function casts(): array
    {
        return [
            'starts_on' => 'date',
            'ends_on' => 'date',
        ];
    }

    public function breaks(): HasMany
    {
        return $this->hasMany(SchoolBreak::class);
    }

    /**
     * Il trimestre che contiene la data indicata (di default oggi), oppure null.
     */
    public static function forDate(?Carbon $date = null): ?self
    {
        $date = ($date ?? now())->toDateString();

        return static::whereDate('starts_on', '<=', $date)
            ->whereDate('ends_on', '>=', $date)
            ->first();
    }
}
