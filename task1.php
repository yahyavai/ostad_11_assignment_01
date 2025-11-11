<?php
//1. Create constants for app name and author.

define("APP_NAME", "BeeTech Solutions");
define("AUTHOR", "Mohammad Yahya");

// 2. Print them using echo, print, and printf.
echo APP_NAME ."<hr>";
print AUTHOR;
echo "<hr>";
printf("App Name: %s, Author: %s", APP_NAME, AUTHOR);

// 3. Create variables for food, transport, and other expenses.

$food = 2000;
$transport = 900;
$others = 500; 

// 4. Calculate total and average expense.

$total = $food + $transport + $others;
$average = $total / 3;
echo "<hr>";
echo "Total Expense: " . $total . "<br>";
echo "Average Expense: " . $average . "<br>";

echo "<hr>";

// 5. If total > 1000, show “Budget Exceeded”, else “Within Budget”.

if ($total > 1000) {
    echo "Budget Exceeded <hr>";
} else {
    echo "Within Budget <hr>";
}

//6. Use ternary and switch case for expense range message.

$ternaryOperator = ($total > 1000) ? "High Spending" : (($total > 500) ? "Moderate Spending" : "Low Spending");
    echo "Ternary Result: $ternaryOperator <br>";

    $range = match(true) {
        $total <= 500 => 1,
        $total <= 1000 => 2,
        default => 3
    };

    switch ($range) {
        case 1:
            echo "Switch Result: Low Spending <hr>";
            break;
        case 2:
            echo "Switch Result: Moderate Spending <hr>";
            break;
        case 3:
            echo "Switch Result: High Spending <hr>";
            break;
        default:
            echo "Switch Result: Something went wrong <hr>";
    }

    // 7. Write a function to calculate total expense.

    function calculateTotalExpense($food, $transport, $others) {
        return $food + $transport + $others;
    }
    echo calculateTotalExpense(1500, 800, 500);

    echo "<hr>";


    // 8. Write another function to check the budget and show the result.

    function checkBudget($total) {
        if ($total > 2500) {
            return "Over Budget";
        } else {
            return "Within Budget";
        }
    }
    echo checkBudget(calculateTotalExpense(54, 800, 500));

?>