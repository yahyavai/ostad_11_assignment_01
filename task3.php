<?php
//1. Start a session and take user name and budget from a simple form

session_start();

define('APP_NAME', 'Expense Calculator');
define('APP_AUTHOR', 'mohammad yahya');

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Budget</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        
        .container{ 
            max-width: 800px; 
            margin: auto; 
            padding: 30px; 
            background: white; 
            border-radius: 10px; 
            box-shadow: 0 0 10px rgba(0,0,0,0.1); 
        }


        h1, h2 {
            color: #333;
        }


        form {
            width: 80%;
            margin: auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;

        }
        .form-group {
            margin-bottom: 15px;
        

        }
   
        input[type="text"], input[type="number"] {
            width: 100%;
            padding: 10px;
            box-sizing: border-box;
            border-radius: 4px;
            border: 1px solid #ccc;
        }
        button {
            padding: 10px 15px;
            background-color: #28a745;
            margin-top: 10px;
            color: white;
            border: none;
            display: flex;
            gap: 10px;
            border-radius: 4px;
            width: 100%;
            cursor: pointer;
            justify-content: center;
        }
        .clear {
            background-color: #dc3545;

        }
        button:hover {
            background-color: #218838;
        }
        .output {
            background-color: #fff;
            padding: 15px;
            border: 1px solid #ddd;
            margin-top: 20px;
        }
    
    </style>
</head>
<body>
    <div class="container">
        <h1><?php echo APP_NAME; ?> - Employee Budget</h1>
        <p><em>Developed by: <?php echo APP_AUTHOR; ?></em></p>

        <h2>Enter Your Details</h2>
        <form method="POST">
            <div class="form-group">
                <input type="text" placeholder="Enter your name" name="name" id="name" required>
            </div>
            <div class="form-group">
                <input type="number" placeholder="Enter your budget" name="budget" id="budget" required>
            </div>
        
//  3. Add a button to delete the session.

                <button type="submit" name="submit">Save & Show</button>
                <button type="submit" name="clear_session" class="clear" 
                        onclick="return confirm('Are you sure you want to delete session?');">
                    Delete Session
                </button>
        </form>
    </div>

    <hr>


</body>
</html>

<?php

/* 2. Store the data in session and show “Welcome, (name)! Your budget is (amount).


4. Create a recursive function to calculate sum from an array.

5. Create a function that applies a discount using a callback.

6. Write a function that divides two numbers and handle errors with try-catch-finally. */

?>

