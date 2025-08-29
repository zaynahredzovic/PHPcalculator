<?php

require_once "Number.php";
require_once "Calculator.php";

interface Operation {
    public function calculate(Number $num1, Number $num2):float;
}