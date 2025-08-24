<?php

namespace App;

class HashMap
{
    public const BUCKETS_QUANTITY = 50;
    public array $buckets;

    public function __construct()
    {
        for ($i = 0; $i < static::BUCKETS_QUANTITY; $i++) {
            $this->buckets[$i] = [];
        }
    }

    public function put(string $key, mixed $value) 
    {
        $hash = $this->hash($key);
       
        $this->buckets[$hash][] = [$key, $value];
    }

    public function get(string $key) : mixed
    {
        $hash = $this->hash($key);

        foreach($this->buckets[$hash] as $item) {
            if (!isset($item[0])) {
                return null;
            }

            if($item[0] === $key) {
                return $item[1];
            }
        } 

        return null;
    }


    private function hash(string $key): int
    {
        $keyLength = strlen($key);

        $sum = 0;
        for ($i = 0; $i < $keyLength; $i++) {
            $sum += ord($key[$i]);
        }

        return $sum % static::BUCKETS_QUANTITY;
    }
}