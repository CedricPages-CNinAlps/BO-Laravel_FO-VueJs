<?php

use Carbon\Carbon;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Validator;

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

if (! function_exists('csvToSql')) {
    /**
     * To perform a quick db:seed
     * convert a CSV file to a string SQl.
     *
     * @return string
     */
    function csvToSql(string $tableName, string $path)
    {
        // F4 : lecture native ; le paquet BayAreaWebPro\SimpleCsv n'a jamais été installé (db:seed plantait)
        $fichier = new \SplFileObject($path);
        $fichier->setFlags(\SplFileObject::READ_CSV | \SplFileObject::READ_AHEAD | \SplFileObject::SKIP_EMPTY | \SplFileObject::DROP_NEW_LINE);
        $fichier->setCsvControl(',', '"', '\\');
        $entetes = null;
        $lignes = [];
        foreach ($fichier as $ligne) {
            if ($entetes === null) {
                $entetes = $ligne;
            } elseif (count($ligne) === count($entetes)) {
                $lignes[] = array_combine($entetes, $ligne);
            }
        }
        $collection = collect($lignes);

        $keys   = '';
        $values = [];

        $dates = ['begin_at', 'end_at', 'validated_at'];

        $keysDates = [];

        $dateTimes = ['publish_at', 'redeem_by', 'ended_at', 'redemption_at', 'expire', 'unsuscribe_at', 'created_at', 'updated_at', 'relaunch_at', 'retrive_at', 'remove_at', 'answered_at', 'read_at', 'email_verified_at', 'expire_at', 'expiration_at'];

        $keysDateTimes = [];

        $collection->each(function ($line) use (&$keys, &$values, $dates, &$keysDates, $dateTimes, &$keysDateTimes) {
            if ('' === trim($keys)) {
                $restricted = [
                    'range',
                ];

                $autorised = [
                    '`range`',
                ];

                $keysLine = array_keys($line);

                foreach ($keysLine as $k => $v) {
                    if (in_array($v, $dates)) {
                        $keysDates[$v] = $k;
                    }

                    if (in_array($v, $dateTimes)) {
                        $keysDateTimes[$v] = $k;
                    }
                }

                $keys = str_replace($restricted, $autorised, '('.implode(',', $keysLine).')');
            }

            $step_at = Carbon::now();

            $lineValues = collect(array_values($line))
                ->transform(function ($lValue, $key) use ($step_at, $keysDates, $keysDateTimes) {
                    if (in_array($key, ['created_at', 'updated_at', 'deleted_at'])) {
                        $random = $step_at;
                    } elseif (in_array($key, ['expire_at'])) {
                        $random = $step_at->copy()->addYears(random_int(1, 3));
                    } elseif (in_array($key, ['relaunch_at'])) {
                        $random = $step_at->copy()->addMonths(1);
                    } else {
                        $random = (bool) random_int(0, 1) ? $step_at->copy()->subDays(random_int(0, 15)) : $step_at->copy()->subDays(random_int(0, 31));
                    }

                    if (
                        in_array($key, $keysDates) &&
                        'NULL' !== $lValue
                    ) {
                        return $random->toDateString();
                    } elseif (
                        in_array($key, $keysDateTimes) &&
                        'NULL' !== $lValue
                    ) {
                        return $random->toDateTimeString();
                    } else {
                        return $lValue;
                    }
                })
                ->toArray();

            $values[] = '("'.implode('","', $lineValues).'")';
        });

        $sql = 'INSERT INTO '.$tableName.' '.$keys.' VALUES '.str_replace('"NULL"', 'NULL', implode(',', $values));

        return $sql;
    }
}
