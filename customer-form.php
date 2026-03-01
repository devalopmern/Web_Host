<?php
// Initialize variables
$name = $city = $pincode = $phone = $email = "";
$nameErr = $cityErr = $pincodeErr = $phoneErr = $emailErr = "";
$successMessage = "";
$formSubmitted = false;

// Process form when submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $formSubmitted = true;
    $isValid = true;

    // Validate Name
    if (empty($_POST["name"])) {
        $nameErr = "Name is required";
        $isValid = false;
    } else {
        $name = sanitize_input($_POST["name"]);
        // Check if name contains only letters and spaces
        if (!preg_match("/^[a-zA-Z\s]+$/", $name)) {
            $nameErr = "Only letters and spaces are allowed";
            $isValid = false;
        } elseif (strlen($name) < 2) {
            $nameErr = "Name must be at least 2 characters long";
            $isValid = false;
        } elseif (strlen($name) > 50) {
            $nameErr = "Name cannot exceed 50 characters";
            $isValid = false;
        }
    }

    // Validate City
    if (empty($_POST["city"])) {
        $cityErr = "City is required";
        $isValid = false;
    } else {
        $city = sanitize_input($_POST["city"]);
        // Check if city contains only letters and spaces
        if (!preg_match("/^[a-zA-Z\s]+$/", $city)) {
            $cityErr = "Only letters and spaces are allowed";
            $isValid = false;
        } elseif (strlen($city) < 2) {
            $cityErr = "City name must be at least 2 characters long";
            $isValid = false;
        }
    }

    // Validate Pin Code
    if (empty($_POST["pincode"])) {
        $pincodeErr = "Pin code is required";
        $isValid = false;
    } else {
        $pincode = sanitize_input($_POST["pincode"]);
        // Check if pincode is exactly 6 digits (Indian format)
        if (!preg_match("/^[0-9]{6}$/", $pincode)) {
            $pincodeErr = "Pin code must be exactly 6 digits";
            $isValid = false;
        }
    }

    // Validate Phone Number
    if (empty($_POST["phone"])) {
        $phoneErr = "Phone number is required";
        $isValid = false;
    } else {
        $phone = sanitize_input($_POST["phone"]);
        // Check if phone number is 10 digits
        if (!preg_match("/^[6-9][0-9]{9}$/", $phone)) {
            $phoneErr = "Phone number must be 10 digits and start with 6-9";
            $isValid = false;
        }
    }

    // Validate Email
    if (empty($_POST["email"])) {
        $emailErr = "Email is required";
        $isValid = false;
    } else {
        $email = sanitize_input($_POST["email"]);
        // Check if email is valid
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Invalid email format";
            $isValid = false;
        }
    }

    // If all validations pass
    if ($isValid) {
        $successMessage = "Customer details submitted successfully!";
        // Here you would typically save to database
        // For demonstration, we'll just show success message
        
        // Optional: Clear form after successful submission
        // $name = $city = $pincode = $phone = $email = "";
    }
}

// Function to sanitize input data
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Details Form - PHP Validation</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
            max-width: 500px;
            width: 100%;
            padding: 40px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            color: #667eea;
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

        input[type="text"],
        input[type="email"],
        input[type="tel"] {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
            font-family: inherit;
        }

        input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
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

        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
            text-align: center;
            font-weight: 500;
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .info-box {
            background: #e3f2fd;
            border-left: 4px solid #2196f3;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 4px;
            font-size: 13px;
            color: #0d47a1;
        }

        .info-box strong {
            display: block;
            margin-bottom: 5px;
        }

        @media (max-width: 600px) {
            .container {
                padding: 25px;
            }

            .header h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Customer Details Form</h1>
            <p>Please fill in your information below</p>
        </div>

        <?php if ($successMessage): ?>
            <div class="success-message">
                <?php echo $successMessage; ?>
            </div>
            <div class="info-box">
                <strong>Submitted Details:</strong>
                <strong>Name:</strong> <?php echo htmlspecialchars($name); ?><br>
                <strong>City:</strong> <?php echo htmlspecialchars($city); ?><br>
                <strong>Pin Code:</strong> <?php echo htmlspecialchars($pincode); ?><br>
                <strong>Phone:</strong> <?php echo htmlspecialchars($phone); ?><br>
                <strong>Email:</strong> <?php echo htmlspecialchars($email); ?>
            </div>
        <?php endif; ?>

        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            
            <!-- Name Field -->
            <div class="form-group">
                <label for="name">Full Name <span class="required">*</span></label>
                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    placeholder="Enter your full name"
                    value="<?php echo htmlspecialchars($name); ?>"
                    class="<?php echo $nameErr ? 'error' : ''; ?>"
                >
                <?php if ($nameErr): ?>
                    <span class="error-message">⚠ <?php echo $nameErr; ?></span>
                <?php endif; ?>
            </div>

            <!-- City Field -->
            <div class="form-group">
                <label for="city">City <span class="required">*</span></label>
                <input 
                    type="text" 
                    id="city" 
                    name="city" 
                    placeholder="Enter your city"
                    value="<?php echo htmlspecialchars($city); ?>"
                    class="<?php echo $cityErr ? 'error' : ''; ?>"
                >
                <?php if ($cityErr): ?>
                    <span class="error-message">⚠ <?php echo $cityErr; ?></span>
                <?php endif; ?>
            </div>

            <!-- Pin Code Field -->
            <div class="form-group">
                <label for="pincode">Pin Code <span class="required">*</span></label>
                <input 
                    type="text" 
                    id="pincode" 
                    name="pincode" 
                    placeholder="Enter 6-digit pin code"
                    maxlength="6"
                    value="<?php echo htmlspecialchars($pincode); ?>"
                    class="<?php echo $pincodeErr ? 'error' : ''; ?>"
                >
                <?php if ($pincodeErr): ?>
                    <span class="error-message">⚠ <?php echo $pincodeErr; ?></span>
                <?php endif; ?>
            </div>

            <!-- Phone Number Field -->
            <div class="form-group">
                <label for="phone">Phone Number <span class="required">*</span></label>
                <input 
                    type="tel" 
                    id="phone" 
                    name="phone" 
                    placeholder="Enter 10-digit phone number"
                    maxlength="10"
                    value="<?php echo htmlspecialchars($phone); ?>"
                    class="<?php echo $phoneErr ? 'error' : ''; ?>"
                >
                <?php if ($phoneErr): ?>
                    <span class="error-message">⚠ <?php echo $phoneErr; ?></span>
                <?php endif; ?>
            </div>

            <!-- Email Field -->
            <div class="form-group">
                <label for="email">Email Address <span class="required">*</span></label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    placeholder="example@email.com"
                    value="<?php echo htmlspecialchars($email); ?>"
                    class="<?php echo $emailErr ? 'error' : ''; ?>"
                >
                <?php if ($emailErr): ?>
                    <span class="error-message">⚠ <?php echo $emailErr; ?></span>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn-submit">Submit Details</button>
        </form>

        <div class="info-box" style="margin-top: 20px;">
            <strong>Validation Rules:</strong>
            • Name: Letters and spaces only (2-50 characters)<br>
            • City: Letters and spaces only (minimum 2 characters)<br>
            • Pin Code: Exactly 6 digits<br>
            • Phone: 10 digits, must start with 6-9<br>
            • Email: Valid email format required
        </div>
    </div>
</body>
</html>
