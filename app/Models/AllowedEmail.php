<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * Un'email autorizzata a entrare nell'app.
 *
 * @property int $id
 * @property string $email
 * @property string|null $classe
 * @property string $role
 */
#[Fillable(['email', 'classe', 'role'])]
class AllowedEmail extends Model
{
    /**
     * Le email vengono sempre salvate in minuscolo, così "Mario@..." e "mario@..." sono la stessa.
     */
    protected function setEmailAttribute(string $value): void
    {
        $this->attributes['email'] = mb_strtolower(trim($value));
    }

    public static function isAllowed(string $email): bool
    {
        return static::where('email', mb_strtolower(trim($email)))->exists();
    }
}
