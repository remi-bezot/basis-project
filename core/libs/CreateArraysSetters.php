<?php

namespace Core\libs;

trait CreateArraysSetters
{
    public function valuesArray(string $setterName, array $values): array
    {
        return [$setterName => $values];
    }

    public function valuesStringSameEverywhere(string $setterName, string $values): array
    {
        return [$setterName => $values];
    }

    public function valuesStringOnlyOneTime(string $setterName, string $values, int $index): array
    {
        $array = [
            $setterName =>
            [$index => $values]
        ];
        return $array;
    }

    public function valuesStringMoreOne(string $setterName, array $values): array
    {
        return [$setterName => $values];
    }

    public function createArraySetterValuesString($setterName, $values, $index = null): array
    {
        if (is_string($values) && $index === null) {
            //same string everywhere
            return $this->valuesStringSameEverywhere($setterName, $values);
        } elseif (is_string($values) && $index !== null) {
            //string only first time
            return $this->valuesStringOnlyOneTime($setterName, $values, $index);
        } elseif (is_array($values)) {
            return $this->valuesStringMoreOne($setterName, $values);
        }
    }
}