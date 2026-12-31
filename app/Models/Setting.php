<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['name', 'value'];

    /** A saved number of seconds, or the default if the admin has not changed it. */
    public static function seconds(string $name, int $default): int
    {
        $value = static::where('name', $name)->value('value');

        return $value !== null ? (int) $value : $default;
    }
}
