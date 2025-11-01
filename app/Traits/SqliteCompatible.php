<?php
// App/Traits/SqliteCompatible.php

namespace App\Traits;

use Illuminate\Support\Facades\DB;

trait SqliteCompatible
{
    /**
     * Get database connection type
     */
    public function getDatabaseType(): string
    {
        return config('database.default');
    }

    /**
     * Check if using SQLite
     */
    public function isSqlite(): bool
    {
        return $this->getDatabaseType() === 'sqlite';
    }

    /**
     * Check if using MySQL
     */
    public function isMysql(): bool
    {
        return $this->getDatabaseType() === 'mysql';
    }

    /**
     * Check if using PostgreSQL
     */
    public function isPgsql(): bool
    {
        return $this->getDatabaseType() === 'pgsql';
    }

    /**
     * Get month expression compatible with database
     */
    public function getMonthExpression($column)
    {
        $connection = $this->getDatabaseType();
        
        switch ($connection) {
            case 'sqlite':
                return DB::raw('CAST(strftime("%m", ' . $column . ') AS INTEGER)');
            case 'pgsql':
                return DB::raw('EXTRACT(MONTH FROM ' . $column . ')');
            case 'mysql':
            default:
                return DB::raw('MONTH(' . $column . ')');
        }
    }
    
    /**
     * Get year expression compatible with database
     */
    public function getYearExpression($column)
    {
        $connection = $this->getDatabaseType();
        
        switch ($connection) {
            case 'sqlite':
                return DB::raw('strftime("%Y", ' . $column . ')');
            case 'pgsql':
                return DB::raw('EXTRACT(YEAR FROM ' . $column . ')');
            case 'mysql':
            default:
                return DB::raw('YEAR(' . $column . ')');
        }
    }

    /**
     * Get day expression compatible with database
     */
    public function getDayExpression($column)
    {
        $connection = $this->getDatabaseType();
        
        switch ($connection) {
            case 'sqlite':
                return DB::raw('CAST(strftime("%d", ' . $column . ') AS INTEGER)');
            case 'pgsql':
                return DB::raw('EXTRACT(DAY FROM ' . $column . ')');
            case 'mysql':
            default:
                return DB::raw('DAY(' . $column . ')');
        }
    }

    /**
     * Get date format expression compatible with database
     */
    public function getDateFormatExpression($column, $format = 'Y-m-d')
    {
        $connection = $this->getDatabaseType();
        
        switch ($connection) {
            case 'sqlite':
                // SQLite strftime format conversion
                $sqliteFormat = str_replace(
                    ['Y', 'm', 'd', 'H', 'i', 's'],
                    ['%Y', '%m', '%d', '%H', '%M', '%S'],
                    $format
                );
                return DB::raw('strftime("' . $sqliteFormat . '", ' . $column . ')');
            case 'pgsql':
                // PostgreSQL TO_CHAR format
                $pgsqlFormat = str_replace(
                    ['Y', 'm', 'd', 'H', 'i', 's'],
                    ['YYYY', 'MM', 'DD', 'HH24', 'MI', 'SS'],
                    $format
                );
                return DB::raw('TO_CHAR(' . $column . ', \'' . $pgsqlFormat . '\')');
            case 'mysql':
            default:
                // MySQL DATE_FORMAT
                $mysqlFormat = str_replace(
                    ['Y', 'm', 'd', 'H', 'i', 's'],
                    ['%Y', '%m', '%d', '%H', '%i', '%s'],
                    $format
                );
                return DB::raw('DATE_FORMAT(' . $column . ', "' . $mysqlFormat . '")');
        }
    }

    /**
     * Add year condition compatible with database
     */
    public function whereYearCompatible($query, $column, $year)
    {
        $connection = $this->getDatabaseType();
        
        switch ($connection) {
            case 'sqlite':
                return $query->whereRaw('strftime("%Y", ' . $column . ') = ?', [(string)$year]);
            case 'pgsql':
                return $query->whereRaw('EXTRACT(YEAR FROM ' . $column . ') = ?', [(string)$year]);
            case 'mysql':
            default:
                return $query->whereYear($column, $year);
        }
    }

    /**
     * Add month condition compatible with database
     */
    public function whereMonthCompatible($query, $column, $month)
    {
        $connection = $this->getDatabaseType();
        
        switch ($connection) {
            case 'sqlite':
                return $query->whereRaw('CAST(strftime("%m", ' . $column . ') AS INTEGER) = ?', [(int)$month]);
            case 'pgsql':
                return $query->whereRaw('EXTRACT(MONTH FROM ' . $column . ') = ?', [(int)$month]);
            case 'mysql':
            default:
                return $query->whereMonth($column, $month);
        }
    }

    /**
     * Add date range condition compatible with database
     */
    public function whereDateRangeCompatible($query, $column, $startDate, $endDate)
    {
        return $query->whereBetween($column, [$startDate, $endDate]);
    }

    /**
     * Get group by month expression for charts and reports
     */
    public function getGroupByMonthExpression($column, $alias = 'period')
    {
        $connection = $this->getDatabaseType();
        
        switch ($connection) {
            case 'sqlite':
                return DB::raw('strftime("%Y-%m", ' . $column . ') as ' . $alias);
            case 'pgsql':
                return DB::raw('TO_CHAR(' . $column . ', \'YYYY-MM\') as ' . $alias);
            case 'mysql':
            default:
                return DB::raw('DATE_FORMAT(' . $column . ', "%Y-%m") as ' . $alias);
        }
    }

    /**
     * Get group by year expression
     */
    public function getGroupByYearExpression($column, $alias = 'year')
    {
        $connection = $this->getDatabaseType();
        
        switch ($connection) {
            case 'sqlite':
                return DB::raw('strftime("%Y", ' . $column . ') as ' . $alias);
            case 'pgsql':
                return DB::raw('EXTRACT(YEAR FROM ' . $column . ') as ' . $alias);
            case 'mysql':
            default:
                return DB::raw('YEAR(' . $column . ') as ' . $alias);
        }
    }

    /**
     * Get current timestamp expression
     */
    public function getCurrentTimestampExpression()
    {
        $connection = $this->getDatabaseType();
        
        switch ($connection) {
            case 'sqlite':
                return DB::raw("datetime('now')");
            case 'pgsql':
                return DB::raw('CURRENT_TIMESTAMP');
            case 'mysql':
            default:
                return DB::raw('NOW()');
        }
    }

    /**
     * Get date subtraction expression
     */
    public function getDateSubtractExpression($column, $days)
    {
        $connection = $this->getDatabaseType();
        
        switch ($connection) {
            case 'sqlite':
                return DB::raw("datetime(" . $column . ", '-" . $days . " days')");
            case 'pgsql':
                return DB::raw($column . " - INTERVAL '" . $days . " days'");
            case 'mysql':
            default:
                return DB::raw('DATE_SUB(' . $column . ', INTERVAL ' . $days . ' DAY)');
        }
    }

    /**
     * Get limit/offset syntax compatible with database
     */
    public function getLimitOffsetSyntax($limit, $offset = 0)
    {
        $connection = $this->getDatabaseType();
        
        if ($connection === 'pgsql') {
            return "LIMIT {$limit} OFFSET {$offset}";
        }
        
        return "LIMIT {$offset}, {$limit}";
    }

    /**
     * Execute raw query with database-specific adaptations
     */
    public function executeCompatibleQuery($query, $bindings = [])
    {
        $connection = $this->getDatabaseType();
        
        // Adapte les requêtes spécifiques si nécessaire
        if ($connection === 'pgsql') {
            // PostgreSQL nécessite souvent des adaptations spécifiques
            $query = str_replace('`', '"', $query); // Remplace les backticks par des doubles quotes
        }
        
        return DB::select($query, $bindings);
    }

    /**
     * Get database-specific random function
     */
    public function getRandomFunction()
    {
        $connection = $this->getDatabaseType();
        
        switch ($connection) {
            case 'sqlite':
                return DB::raw('RANDOM()');
            case 'pgsql':
                return DB::raw('RANDOM()');
            case 'mysql':
            default:
                return DB::raw('RAND()');
        }
    }

    /**
     * Get database-specific string concatenation operator
     */
    public function getConcatOperator()
    {
        $connection = $this->getDatabaseType();
        
        switch ($connection) {
            case 'sqlite':
            case 'pgsql':
                return '||';
            case 'mysql':
            default:
                return 'CONCAT';
        }
    }
}