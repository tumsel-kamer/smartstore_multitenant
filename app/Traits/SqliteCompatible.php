<?php

namespace App\Traits;

use Illuminate\Support\Facades\DB;

trait SqliteCompatible
{
    /**
     * Get the database driver name
     */
    protected function getDatabaseDriver(): string
    {
        return DB::connection()->getDriverName();
    }

    /**
     * Check if using SQLite
     */
    protected function isSqlite(): bool
    {
        return $this->getDatabaseDriver() === 'sqlite';
    }

    /**
     * Check if using MySQL
     */
    protected function isMysql(): bool
    {
        return in_array($this->getDatabaseDriver(), ['mysql', 'mariadb']);
    }

    /**
     * Check if using PostgreSQL
     */
    protected function isPostgres(): bool
    {
        return $this->getDatabaseDriver() === 'pgsql';
    }

    /**
     * Get the YEAR expression for the current database
     */
    protected function yearExpression(string $column): string
    {
        return match ($this->getDatabaseDriver()) {
            'sqlite' => "strftime('%Y', {$column})",
            'pgsql' => "EXTRACT(YEAR FROM {$column})",
            default => "YEAR({$column})", // MySQL, MariaDB
        };
    }

    /**
     * Get the MONTH expression for the current database
     */
    protected function monthExpression(string $column): string
    {
        return match ($this->getDatabaseDriver()) {
            'sqlite' => "strftime('%m', {$column})",
            'pgsql' => "EXTRACT(MONTH FROM {$column})",
            default => "MONTH({$column})", // MySQL, MariaDB
        };
    }

    /**
     * Get the DAY expression for the current database
     */
    protected function dayExpression(string $column): string
    {
        return match ($this->getDatabaseDriver()) {
            'sqlite' => "strftime('%d', {$column})",
            'pgsql' => "EXTRACT(DAY FROM {$column})",
            default => "DAY({$column})", // MySQL, MariaDB
        };
    }

    /**
     * Get the DATE expression for the current database
     */
    protected function dateExpression(string $column): string
    {
        return match ($this->getDatabaseDriver()) {
            'sqlite' => "DATE({$column})",
            'pgsql' => "{$column}::DATE",
            default => "DATE({$column})", // MySQL, MariaDB
        };
    }

    /**
     * Get the WEEK expression for the current database
     */
    protected function weekExpression(string $column): string
    {
        return match ($this->getDatabaseDriver()) {
            'sqlite' => "strftime('%W', {$column})",
            'pgsql' => "EXTRACT(WEEK FROM {$column})",
            default => "WEEK({$column})", // MySQL, MariaDB
        };
    }

    /**
     * Get the QUARTER expression for the current database
     */
    protected function quarterExpression(string $column): string
    {
        return match ($this->getDatabaseDriver()) {
            'sqlite' => "CAST((CAST(strftime('%m', {$column}) AS INTEGER) + 2) / 3 AS INTEGER)",
            'pgsql' => "EXTRACT(QUARTER FROM {$column})",
            default => "QUARTER({$column})", // MySQL, MariaDB
        };
    }

    /**
     * Get the HOUR expression for the current database
     */
    protected function hourExpression(string $column): string
    {
        return match ($this->getDatabaseDriver()) {
            'sqlite' => "strftime('%H', {$column})",
            'pgsql' => "EXTRACT(HOUR FROM {$column})",
            default => "HOUR({$column})", // MySQL, MariaDB
        };
    }

    /**
     * Get DATE_ADD expression for the current database
     * 
     * @param string $column The date column
     * @param int $value The value to add
     * @param string $unit The unit (day, month, year, hour, minute)
     */
    protected function dateAddExpression(string $column, int $value, string $unit = 'day'): string
    {
        return match ($this->getDatabaseDriver()) {
            'sqlite' => "DATE({$column}, '+{$value} {$unit}')",
            'pgsql' => "{$column} + INTERVAL '{$value} {$unit}'",
            default => "DATE_ADD({$column}, INTERVAL {$value} " . strtoupper($unit) . ")", // MySQL
        };
    }

    /**
     * Get DATE_SUB expression for the current database
     * 
     * @param string $column The date column
     * @param int $value The value to subtract
     * @param string $unit The unit (day, month, year, hour, minute)
     */
    protected function dateSubExpression(string $column, int $value, string $unit = 'day'): string
    {
        return match ($this->getDatabaseDriver()) {
            'sqlite' => "DATE({$column}, '-{$value} {$unit}')",
            'pgsql' => "{$column} - INTERVAL '{$value} {$unit}'",
            default => "DATE_SUB({$column}, INTERVAL {$value} " . strtoupper($unit) . ")", // MySQL
        };
    }

    /**
     * Get CONCAT expression for the current database
     */
    protected function concatExpression(array $columns): string
    {
        if ($this->isPostgres() || $this->isSqlite()) {
            return implode(' || ', $columns);
        }
        
        return 'CONCAT(' . implode(', ', $columns) . ')';
    }

    /**
     * Get IF/CASE expression for the current database
     */
    protected function ifExpression(string $condition, string $trueValue, string $falseValue): string
    {
        if ($this->isSqlite() || $this->isPostgres()) {
            return "CASE WHEN {$condition} THEN {$trueValue} ELSE {$falseValue} END";
        }
        
        return "IF({$condition}, {$trueValue}, {$falseValue})";
    }

    /**
     * Get GROUP_CONCAT/STRING_AGG expression for the current database
     */
    protected function groupConcatExpression(string $column, string $separator = ','): string
    {
        return match ($this->getDatabaseDriver()) {
            'pgsql' => "STRING_AGG({$column}, '{$separator}')",
            'sqlite' => "GROUP_CONCAT({$column}, '{$separator}')",
            default => "GROUP_CONCAT({$column} SEPARATOR '{$separator}')", // MySQL
        };
    }
}