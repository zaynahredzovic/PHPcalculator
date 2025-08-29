<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Calculator class</title>
</head>
<body>
    <div class="calc-container">
    <form action="includes/formHandler.php" method="POST">
        <input type="number" name="num1" placeholder="Number 1">
        <select name="operator" id="operator">
            <option value="add">+</option>
            <option value="subtract">-</option>
            <option value="multiply">*</option>
            <option value="devide">/</option>
        </select>
        <input type="number" name="num2" placeholder="Number 2">
        
        <button>Calculate</button>
    </form>

    </div>
</body>
</html>