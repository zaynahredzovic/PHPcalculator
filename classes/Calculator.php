<?php

require_once "Number.php";
require_once "Operation.php";

class Calculator{
    public function compute(Operation $operation, Number $num1, Number $num2): float{
        return $operation->calculate($num1, $num2);
    }
}

