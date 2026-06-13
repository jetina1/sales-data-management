<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

class DbDate
{
    public static function isSqlite(): bool
    {
        return DB::connection()->getDriverName() === 'sqlite';
    }

    public static function year(string $column): string
    {
        return self::isSqlite()
            ? "CAST(strftime('%Y', {$column}) AS INTEGER)"
            : "YEAR({$column})";
    }

    public static function month(string $column): string
    {
        return self::isSqlite()
            ? "CAST(strftime('%m', {$column}) AS INTEGER)"
            : "MONTH({$column})";
    }

    public static function date(string $column): string
    {
        return self::isSqlite()
            ? "date({$column})"
            : "DATE({$column})";
    }
}
