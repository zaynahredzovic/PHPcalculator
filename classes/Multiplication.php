<?php

require_once "Number.php";
require_once "Calculator.php";
require_once "Operation.php";

class Multiplication implements Operation{
    public function calculate(Number $num1, Number $num2):float{
        return $num1->value * $num2->value;
    }
}
