<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Interactive Gold Converter</title>
    <style>
        /* CSS to style the page */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5; /* Light gray background */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
niggativity
        
        .converter-card {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px; /* Keeps the form neatly sized */
        }

        h2 {
            text-align: center;
            color: #333333;
            margin-top: 0;
        }

        label {
            font-weight: bold;
            color: #555555;
            display: block;
            margin-bottom: 8px;
        }

        input[type="number"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #cccccc;
            border-radius: 6px;
            box-sizing: border-box; /* Ensures padding stays inside the box width */
            font-size: 16px;
        }

        button {
            width: 100%;
            background-color: #d4af37; /* A nice Gold color */
            color: white;
            padding: 12px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s; /* Smooth color change on hover */
        }

        button:hover {
            background-color: #b5952f; /* Darker gold when hovered */
        }

        .results-box {
            margin-top: 25px;
            padding: 15px;
            background-color: #fffde7; /* Very pale yellow */
            border-left: 5px solid #d4af37;
            border-radius: 4px;
            color: #333333;
        }
    </style>
</head>
<body>

    <div class="converter-card">
        <h2>Gold Converter</h2>

        <form method="POST" action="">
            <label for="weight">Gold Weight (Grams):</label>
            <input type="number" step="any" name="weightGrams" id="weight" placeholder="e.g., 250" required>
            
            <label for="price">Price per Gram:</label>
            <input type="number" step="any" name="pricePerGram" id="price" placeholder="e.g., 3500" required>
            
            <button type="submit">Calculate Value</button>
        </form>

        <?php
        // PHP Logic
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            
            $weightGrams = $_POST['weightGrams'];
            $pricePerGram = $_POST['pricePerGram'];

            // Computations
            $weightOunces = $weightGrams / 28.3495;
            $weightKilograms = $weightGrams / 1000;
            $totalValue = $weightGrams * $pricePerGram;

            // Styled Output
            echo "<div class='results-box'>";
            echo "<h3>Results:</h3>";
            echo "<b>Original Weight:</b> " . number_format($weightGrams, 2) . " g<br><br>";
            
            echo "<b>In Ounces:</b> " . number_format($weightOunces, 4) . " oz<br>";
            echo "<b>In Kilograms:</b> " . number_format($weightKilograms, 3) . " kg<br><br>";
            
            echo "<b>Total Gold Value:</b> $" . number_format($totalValue, 2) . "<br>";
            echo "</div>";
        }
        ?>
    </div>

</body>

</html>
