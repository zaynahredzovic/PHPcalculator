<?php

require_once "Number.php";
require_once "Calculator.php";
require_once "Operation.php";

class Division implements Operation{
    public function calculate(Number $num1, Number $num2):float{
        if($num2 -> value == 0){
            throw new exeption("Division by zero!");
        }
        return $num1->value / $num2->value;
    }
}