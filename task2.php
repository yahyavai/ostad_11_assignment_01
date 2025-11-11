<?PHP

// 1. Create an array with categories and expenses.
$expenses = [
    "food" => 2000,
    "transport" => 900,
    "accommodation" => 5000,
    "others" => 500
];

echo "<pre>";
  print_r($expenses);
echo "</pre>";

echo "<hr>";

// 2. Use array functions like array_push, array_pop, array_merge, and array_sum.
array_push($expenses, ["entertainment" => 1200]);

echo "<pre>";
  print_r($expenses);
echo "</pre>";

echo "<hr>";

$nation = ["Banglali", "Indian", "American", "Canadian", "Japanese"];

array_pop($nation);
echo "<pre>";
  print_r($nation);
echo "</pre> <hr>";

echo "<pre>";
  print_r(array_merge($expenses, $nation));
echo "</pre>";

echo "<hr>";

$mark = ["Math" => 85, "Science" => 90, "English" => 78, "History" => 88];

echo "<pre>";
  print_r(array_sum ($mark));
echo "</pre>";

echo "<hr>";

//3. Convert a string of expenses to array (explode) and back to string (implode).

$taka = "500, 1000, 1500, 2000, 2500";
$explodeArray = explode(", ", $taka); 
$implodeArray = implode(", ", $explodeArray);
echo "<pre>";
echo "Expense Array: ";
print_r($explodeArray);
echo "</pre>";
echo "<hr>";
echo "<pre>";
echo "Imploded String: " . $implodeArray;
echo "</pre> <hr>";  

// 4. Use string functions like strtoupper, strlen, substr, and str_replace.

$text = "Bangladesh is a beautiful country. I love Bangladesh. Living in Bangladesh is fun.";
echo "Uppercase: " . strtoupper($text) . "<br>";
echo "Length: " . strlen($text) . "<br>";
echo "Substring: " . substr($text, 0, 8) . "<br>";
echo "Replaced String: " . str_replace("fun", "awesome", $text) . "<hr>";

//5. Create a file named expenses.txt and write your expense data into it.

// 6. Append a new expense and read the file to show data on page.
$file = 'expenses.txt';
$expenseData = "food = 5000/=;<br> homeRent = 15000/=; <br>transport = 2000/=;<br>electrecityBill = 1520/=; <br>others = 1000/=; ";
file_put_contents($file, $expenseData);

echo file_get_contents($file);
echo "<hr>";