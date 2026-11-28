<?php

declare(strict_types=1);

namespace SetCMS\Validation;

use UnitEnum;
use BackedEnum;
use SetCMS\Validation\Exception\ValidationException;

class Enum extends Any
{

    protected string $enumClass;

    public function enum(string $enumClass): void
    {
        $this->enumClass = $enumClass;
    }

    /**
     * @template T of \UnitEnum
     * @param class-string<T> $enumClass
     * @return T
     */
    public function val(string $enumClass): UnitEnum
    {
        $this->validate();

        $this->enumClass = $enumClass;

        try {
            if (is_subclass_of($enumClass, BackedEnum::class)) {
                /** @var T */
                return $enumClass::from($this->value);
            }

            $this->throw(new ValidationException(sprintf('%s должен иметь тип BackedEnum', get_debug_type($enumClass))));
            return $enumClass::cases()[0];
        } catch (\Throwable $ex) {
            $this->throw($ex);
            return $enumClass::cases()[0];
        }
    }
}
