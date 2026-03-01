<?php
// Initialize variables
$n1 = $n2 = "";
$n1Err = $n2Err = "";
$primeNumbers = array();
$formSubmitted = false;

// Process form when submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $formSubmitted = true;
    $isValid = true;

    // Validate first number (n1)
    if (empty($_POST["n1"])) {
        $n1Err = "First number is required";
        $isValid = false;
    } else {
        $n1 = sanitize_input($_POST["n1"]);
        if (!is_numeric($n1) || $n1 < 0) {
            $n1Err = "Please enter a valid positive number";
            $isValid = false;
        } elseif ($n1 > 100000) {
            $n1Err = "Number too large (max: 100000)";
            $isValid = false;
        } else {
            $n1 = intval($n1);
        }
    }

    // Validate second number (n2)
    if (empty($_POST["n2"])) {
        $n2Err = "Second number is required";
        $isValid = false;
    } else {
        $n2 = sanitize_input($_POST["n2"]);
        if (!is_numeric($n2) || $n2 < 0) {
            $n2Err = "Please enter a valid positive number";
            $isValid = false;
        } elseif ($n2 > 100000) {
            $n2Err = "Number too large (max: 100000)";
            $isValid = false;
        } else {
            $n2 = intval($n2);
        }
    }

    // Additional validation: n2 should be greater than n1
    if ($isValid && $n2 <= $n1) {
        $n2Err = "Second number must be greater than first number";
        $isValid = false;
    }

    // If validation passes, find prime numbers
    if ($isValid) {
        $primeNumbers = findPrimeNumbers($n1, $n2);
    }
}

// Function to sanitize input
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Function to check if a number is prime
function isPrime($num) {
    if ($num < 2) {
        return false;
    }
    if ($num == 2) {
        return true;
    }
    if ($num % 2 == 0) {
        return false;
    }
    
    // Check odd divisors up to square root
    for ($i = 3; $i <= sqrt($num); $i += 2) {
        if ($num % $i == 0) {
            return false;
        }
    }
    return true;
}

// Function to find all prime numbers between n1 and n2
function findPrimeNumbers($start, $end) {
    $primes = array();
    
    for ($i = $start; $i <= $end; $i++) {
        if (isPrime($i)) {
            $primes[] = $i;
        }
    }
    
    return $primes;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prime Numbers Finder - PHP</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 50%, #d946ef 100%);
            min-height: 100vh;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 600px;
            width: 100%;
            padding: 40px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            color: #6366f1;
            font-size: 28px;
            margin-bottom: 10px;
        }

        .header p {
            color: #666;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
            font-size: 14px;
        }

        .required {
            color: #e74c3c;
        }

        input[type="number"] {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
            font-family: inherit;
        }

        input:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        input.error {
            border-color: #e74c3c;
            background-color: #fff5f5;
        }

        .error-message {
            color: #e74c3c;
            font-size: 12px;
            margin-top: 5px;
            display: block;
            font-weight: 500;
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(99, 102, 241, 0.4);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .result-box {
            background: #f0f9ff;
            border-left: 4px solid #0ea5e9;
            padding: 20px;
            margin-top: 25px;
            border-radius: 8px;
        }

        .result-box h3 {
            color: #0c4a6e;
            margin-bottom: 15px;
            font-size: 18px;
        }

        .prime-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(60px, 1fr));
            gap: 10px;
            margin-top: 15px;
        }

        .prime-number {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: white;
            padding: 10px;
            border-radius: 8px;
            text-align: center;
            font-weight: 600;
            font-size: 16px;
            box-shadow: 0 2px 8px rgba(99, 102, 241, 0.3);
        }

        .no-primes {
            color: #dc2626;
            font-weight: 500;
            padding: 10px;
            background: #fee2e2;
            border-radius: 8px;
            text-align: center;
        }

        .stats {
            background: #f3f4f6;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .stats p {
            color: #374151;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .stats strong {
            color: #6366f1;
        }

        .info-box {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 12px;
            margin-top: 20px;
            border-radius: 4px;
            font-size: 13px;
            color: #92400e;
        }

        @media (max-width: 600px) {
            .container {
                padding: 25px;
            }

            .header h1 {
                font-size: 24px;
            }

            .prime-grid {
                grid-template-columns: repeat(auto-fill, minmax(50px, 1fr));
                gap: 8px;
            }

            .prime-number {
                padding: 8px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Prime Numbers Finder</h1>
            <p>Find all prime numbers between two numbers</p>
        </div>

        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            
            <!-- First Number -->
            <div class="form-group">
                <label for="n1">First Number (n1) <span class="required">*</span></label>
                <input 
                    type="number" 
                    id="n1" 
                    name="n1" 
                    placeholder="Enter first number"
                    value="<?php echo htmlspecialchars($n1); ?>"
                    class="<?php echo $n1Err ? 'error' : ''; ?>"
                    min="0"
                >
                <?php if ($n1Err): ?>
                    <span class="error-message">⚠ <?php echo $n1Err; ?></span>
                <?php endif; ?>
            </div>

            <!-- Second Number -->
            <div class="form-group">
                <label for="n2">Second Number (n2) <span class="required">*</span></label>
                <input 
                    type="number" 
                    id="n2" 
                    name="n2" 
                    placeholder="Enter second number"
                    value="<?php echo htmlspecialchars($n2); ?>"
                    class="<?php echo $n2Err ? 'error' : ''; ?>"
                    min="0"
                >
                <?php if ($n2Err): ?>
                    <span class="error-message">⚠ <?php echo $n2Err; ?></span>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn-submit">Find Prime Numbers</button>
        </form>

        <?php if ($formSubmitted && empty($n1Err) && empty($n2Err)): ?>
            <div class="result-box">
                <div class="stats">
                    <p><strong>Range:</strong> <?php echo $n1; ?> to <?php echo $n2; ?></p>
                    <p><strong>Total Numbers in Range:</strong> <?php echo ($n2 - $n1 + 1); ?></p>
                    <p><strong>Prime Numbers Found:</strong> <?php echo count($primeNumbers); ?></p>
                </div>

                <h3>Prime Numbers:</h3>
                
                <?php if (count($primeNumbers) > 0): ?>
                    <div class="prime-grid">
                        <?php foreach ($primeNumbers as $prime): ?>
                            <div class="prime-number"><?php echo $prime; ?></div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="no-primes">
                        No prime numbers found in this range!
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="info-box">
            <strong>Note:</strong> A prime number is a natural number greater than 1 that has no positive divisors other than 1 and itself. For example: 2, 3, 5, 7, 11, 13, 17, 19, 23, 29...
        </div>
    </div>

    <script>
        // Simple client-side validation for better UX
        document.getElementById('n1').addEventListener('input', function() {
            if (this.value < 0) this.value = 0;
        });

        document.getElementById('n2').addEventListener('input', function() {
            if (this.value < 0) this.value = 0;
        });
    </script>
</body>
</html>
