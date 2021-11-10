<?php

// use Carbon\Carbon;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Validator;

if (! function_exists('routeIsParams')) {
    /**
     * Check if the actual route the same with those params.
     *
     * @return bool
     */
    function routeIsParams(string $route, array $params = [])
    {
        return Request::is(ltrim(route($route, $params, false), '/'));
    }
}

if (! function_exists('recursive_array_replace')) {
    /**
     * recursive_array_replace.
     *
     * @param mixed $array
     *
     * @return array|string
     */
    function recursive_array_replace(string $find, string $replace, $array, bool $inKey = false)
    {
        if (! is_array($array)) {
            if ($inKey) {
                return $array;
            }

            return str_replace($find, $replace, $array);
        }

        $newArray = [];

        foreach ($array as $key => $value) {
            if (
                $inKey &&
                'integer' !== gettype($key)
            ) {
                /** @var string $key */
                $key = $key;

                $key = str_replace($find, $replace, $key);
            }

            $newArray[$key] = recursive_array_replace($find, $replace, $value, $inKey);
        }

        return $newArray;
    }
}

if (! function_exists('numberFormat')) {
    /**
     * Format the number with the passed value.
     *
     * @return string
     */
    function numberFormat(float $number)
    {
        return number_format($number, 0, ',', ' ');
    }
}

if (! function_exists('formatOctets')) {
    /**
     * Format octets to ko, mo, go, to.
     *
     * @return int|string
     */
    function formatOctets(int $size, int $precision = 2)
    {
        if ($size > 0) {
            $size     = $size;
            $base     = log($size) / log(1000);
            $suffixes = [' octets', ' Ko', ' Mo', ' Go', ' To'];

            return round(pow(1000, $base - floor($base)), $precision).$suffixes[floor($base)];
        } else {
            return $size;
        }
    }
}

if (! function_exists('formatBytes')) {
    /**
     * Format bytes to kb, mb, gb, tb.
     *
     * @return int|string
     */
    function formatBytes(int $size, int $precision = 2)
    {
        if ($size > 0) {
            $size     = $size;
            $base     = log($size) / log(1024);
            $suffixes = [' bytes', ' KB', ' MB', ' GB', ' TB'];

            return round(pow(1024, $base - floor($base)), $precision).$suffixes[floor($base)];
        } else {
            return $size;
        }
    }
}

if (! function_exists('generate_random_string')) {
    /**
     * Generate random string.
     *
     * @return string
     */
    function generate_random_string(int $length = 25, string $type = 'ALPHANUMERIC')
    {
        switch ($type) {
            case 'ALPHA':
                $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
                break;

            case 'NUMERIC':
                $characters = '0123456789';
                break;

            case 'ALPHA_LOWER':
                $characters = 'abcdefghijklmnopqrstuvwxyz';
                break;

            case 'ALPHANUMERIC':
            default:
                $characters = 'abcdefghijkmnopqrstuvwxyz0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';

                break;
        }

        $charactersLength = strlen($characters);
        $randomString     = '';

        for ($i=0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }

        return $randomString;
    }
}

if (! function_exists('get_unique_string')) {
    /**
     * Get unique string for a specifieg column table.
     *
     * @return string
     */
    function get_unique_string(string $table, string $column, int $length = 25, string $type = 'ALPHANUMERIC')
    {
        $string = generate_random_string($length, $type);

        $validator = Validator::make(
            [$column => $string],
            [$column => 'unique:'.$table.','.$column]
        );

        if ($validator->fails()) {
            return get_unique_string($table, $column, $length, $type);
        }

        return $string;
    }
}

//if (! function_exists('csvToSql')) {
//    /**
//     * To perform a quick db:seed
//     * convert a CSV file to a string SQl.
//     *
//     * @return string
//     */
//    function csvToSql(string $tableName, string $path)
//    {
//        $collection = collect(SimpleCsv::import($path)->toArray());
//
//        $keys   = '';
//        $values = [];
//
//        $dates = ['begin_at', 'end_at', 'validated_at'];
//
//        $keysDates = [];
//
//        $dateTimes = ['publish_at', 'redeem_by', 'ended_at', 'redemption_at', 'expire', 'unsuscribe_at', 'created_at', 'updated_at', 'relaunch_at', 'retrive_at', 'remove_at', 'answered_at', 'read_at', 'email_verified_at', 'expire_at', 'expiration_at'];
//
//        $keysDateTimes = [];
//
//        $collection->each(function ($line) use (&$keys, &$values, $dates, &$keysDates, $dateTimes, &$keysDateTimes) {
//            if ('' === trim($keys)) {
//                $restricted = [
//                    'range',
//                ];
//
//                $autorised = [
//                    '`range`',
//                ];
//
//                $keysLine = array_keys($line);
//
//                foreach ($keysLine as $k => $v) {
//                    if (in_array($v, $dates)) {
//                        $keysDates[$v] = $k;
//                    }
//
//                    if (in_array($v, $dateTimes)) {
//                        $keysDateTimes[$v] = $k;
//                    }
//                }
//
//                $keys = str_replace($restricted, $autorised, '('.implode(',', $keysLine).')');
//            }
//
//            $step_at = Carbon::now();
//
//            $lineValues = collect(array_values($line))
//                ->transform(function ($lValue, $key) use ($step_at, $keysDates, $keysDateTimes) {
//                    if (in_array($key, ['created_at', 'updated_at', 'deleted_at'])) {
//                        $random = $step_at;
//                    } elseif (in_array($key, ['expire_at'])) {
//                        $random = $step_at->copy()->addYears(random_int(1, 3));
//                    } elseif (in_array($key, ['relaunch_at'])) {
//                        $random = $step_at->copy()->addMonths(1);
//                    } else {
//                        $random = (bool) random_int(0, 1) ? $step_at->copy()->subDays(random_int(0, 15)) : $step_at->copy()->subDays(random_int(0, 31));
//                    }
//
//                    if (
//                        in_array($key, $keysDates) &&
//                        'NULL' !== $lValue
//                    ) {
//                        return $random->toDateString();
//                    } elseif (
//                        in_array($key, $keysDateTimes) &&
//                        'NULL' !== $lValue
//                    ) {
//                        return $random->toDateTimeString();
//                    } else {
//                        return $lValue;
//                    }
//                })
//                ->toArray();
//
//            $values[] = '("'.implode('","', $lineValues).'")';
//        });
//
//        $sql = 'INSERT INTO '.$tableName.' '.$keys.' VALUES '.str_replace('"NULL"', 'NULL', implode(',', $values));
//
//        return $sql;
//    }
//}
