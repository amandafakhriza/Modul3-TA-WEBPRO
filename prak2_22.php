<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    function kalkulator(float $a, string $op, float $b) {

        switch ($op) {

            case "+":
                return $a + $b;

            case "-":
                return $a - $b;

            case "*":
                return $a * $b;

            case "/":
                return ($b == 0) ? "Error: Pembagian dengan nol tidak diperbolehkan." : $a / $b;

            case "%":
                return ($b == 0) ? "Error: Modulus dengan nol tidak diperbolehkan." : $a % $b;

            case "^":
                return pow($a, $b);

            default:
                return "Operator tidak valid";
        }
    }
    echo kalkulator(a: 3, op: "+", b: 5); // Output: 8

    echo ("\n" . kalkulator(a: 10, op: "/", b: 20)); // Output: 0.5

    echo ("\n" . kalkulator(a: 10, op: "x", b: 20)); // Output: Operator tidak valid

    ?>
</body>
</html>