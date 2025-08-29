<?php

class Number {
    public float $value;
    public function __construct(float $value){
        $this->value=$value;
    }
}

interface Operation {
    public function calculate(Number $num1, Number $num2):float;
}

class Addition implements Operation{
    public function calculate(Number $num1, Number $num2):float{
        return $num1->value + $num2->value;
    }
}

class Subtraction implements Operation{
    public function calculate(Number $num1, Number $num2):float{
        return $num1->value - $num2->value;
    }
}

class Multiplication implements Operation{
    public function calculate(Number $num1, Number $num2):float{
        return $num1->value * $num2->value;
    }
}

class Division implements Operation{
    public function calculate(Number $num1, Number $num2):float{
        if($num2 -> value == 0){
            throw new exeption("Division by zero!");
        }
        return $num1->value / $num2->value;
    }
}

class Calculator{
    public function compute(Operation $operation, Number $num1, Number $num2): float{
        return $operation->calculate($num1, $num2);
    }
}

