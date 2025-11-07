<?php
// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Set session path for InfinityFree
ini_set('session.save_path', '/tmp');
session_start();

// Check if user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

// Initialize variables
$passenger_name = $flight_number = $departure_date = $class = $passengers = $pnr = "";
$error = "";
$success = false;

// Process form data when form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Validate and sanitize input data
    $passenger_name = trim($_POST['passenger_name']);
    $flight_number = trim($_POST['flight_number']);
    $departure_date = $_POST['departure_date'];
    $class = $_POST['class'];
    $passengers = intval($_POST['passengers']);
    
    // Validation
    if (empty($passenger_name) || empty($flight_number) || empty($departure_date) || empty($class) || $passengers < 1) {
        $error = "Please fill in all required fields correctly.";
    } elseif (!preg_match("/^[a-zA-Z\s]+$/", $passenger_name)) {
        $error = "Passenger name should contain only letters and spaces.";
    } elseif ($passengers > 10) {
        $error = "Maximum 10 passengers allowed per booking.";
    } else {
        // Generate unique PNR
        $pnr = "PNR" . rand(100000, 999999);
        $success = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking <?php echo $success ? 'Confirmation' : 'Error'; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Add your process_booking.php styles here */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            width: 500px;
            padding: 2.5rem;
            border-radius: 20px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            text-align: center;
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .icon {
            font-size: 4rem;
            margin-bottom: 1.5rem;
        }

        .success .icon {
            color: #28a745;
        }

        .error .icon {
            color: #dc3545;
        }

        h1 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .message {
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            text-align: left;
        }

        .success .message {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .error .message {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .btn {
            padding: 12px 24px;
            font-size: 1rem;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>
<body>
    <div class="container <?php echo $success ? 'success' : 'error'; ?>">
        <?php if ($success): ?>
            <div class="icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h1>Booking Confirmed!</h1>
            
            <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 12px; margin-bottom: 2rem;">
                <h3 style="color: #28a745; margin-bottom: 1rem;">PNR: <?php echo $pnr; ?></h3>
                <p><strong>Passenger:</strong> <?php echo htmlspecialchars($passenger_name); ?></p>
                <p><strong>Flight:</strong> <?php echo htmlspecialchars($flight_number); ?></p>
                <p><strong>Date:</strong> <?php echo date('F j, Y', strtotime($departure_date)); ?></p>
                <p><strong>Class:</strong> <?php echo htmlspecialchars($class); ?></p>
                <p><strong>Passengers:</strong> <?php echo $passengers; ?></p>
            </div>

            <a href="homepage.php" class="btn">
                <i class="fas fa-home"></i> Back to Home
            </a>

        <?php else: ?>
            <div class="icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <h1>Booking Failed</h1>
            
            <div class="message">
                <p><strong>Error:</strong> <?php echo $error; ?></p>
            </div>

            <a href="booking.php" class="btn">
                <i class="fas fa-arrow-left"></i> Try Again
            </a>
        <?php endif; ?>
    </div>
</body>
</html>