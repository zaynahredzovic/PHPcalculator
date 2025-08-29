<?php

    set_include_path(__DIR__.'/../classes');
    require_once "Number.php";
    require_once "Calculator.php";
    require_once "Addition.php";
    require_once "Subtraction.php";
    require_once "Multiplication.php";
    require_once "Division.php";

if ($_SERVER["REQUEST_METHOD"] == "POST"){

    $num1 = new Number(filter_input(INPUT_POST, "num1",FILTER_SANITIZE_NUMBER_FLOAT));
    $num2 = new Number(filter_input(INPUT_POST, "num2",FILTER_SANITIZE_NUMBER_FLOAT));
    $operator = htmlspecialchars($_POST["operator"]);


    $calculator = new Calculator();
    $result = 0;
  
     switch($operator){
        case "add":
           $result= $calculator->compute(new Addition(), $num1, $num2);
           break;
        case "subtract":
            $result=$calculator->compute(new Subtraction(), $num1, $num2);
            break;
        case "multiply":
            $result=$calculator->compute(new Multiplication(), $num1, $num2);
            break;
        case "divide":
            $result=$calculator->compute(new Division(), $num1, $num2);
            break;
        default:
            $result ="Invalid operator!";
    }
    echo "<p class='calc-result'>Result = " . $result . "</p>";
}