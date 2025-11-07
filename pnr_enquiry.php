<?php
// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Set session path for InfinityFree - MUST be before session_start()
ini_set('session.save_path', '/tmp');
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PNR Enquiry</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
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
            width: 480px;
            padding: 2.5rem;
            border-radius: 20px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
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

        .form-title {
            font-size: 2rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .search-icon {
            text-align: center;
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #667eea;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        form {
            margin: 0;
        }

        .input-group {
            position: relative;
            margin-bottom: 2rem;
        }

        .input-group i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #667eea;
            font-size: 1.1rem;
            z-index: 2;
            transition: all 0.3s ease;
        }

        input {
            width: 100%;
            padding: 15px 15px 15px 50px;
            font-size: 16px;
            border: 2px solid #e1e5ee;
            border-radius: 12px;
            background: #fff;
            transition: all 0.3s ease;
            color: #333;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.2);
            transform: translateY(-2px);
        }

        input:focus + label, 
        input:not(:placeholder-shown) + label {
            top: -12px;
            left: 10px;
            font-size: 12px;
            color: #667eea;
            background: #fff;
            padding: 0 8px;
            font-weight: 600;
        }

        input:focus ~ i {
            color: #764ba2;
            transform: translateY(-50%) scale(1.1);
        }

        label {
            position: absolute;
            left: 50px;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
            font-size: 16px;
            pointer-events: none;
            transition: all 0.3s ease;
            background: transparent;
        }

        .btn {
            width: 100%;
            padding: 16px;
            font-size: 1.1rem;
            font-weight: 600;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
            position: relative;
            overflow: hidden;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6);
        }

        .btn:active {
            transform: translateY(-1px);
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 10px 20px;
            background: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
            margin-bottom: 1rem;
        }

        .back-btn:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }

        /* Results Styling */
        .result {
            margin-top: 2rem;
            padding: 2rem;
            border-radius: 15px;
            background: linear-gradient(135deg, #f8f9ff 0%, #f0f2ff 100%);
            border: 2px solid #e1e5ee;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .result h3 {
            color: #333;
            margin-bottom: 1.5rem;
            text-align: center;
            font-size: 1.5rem;
            font-weight: 600;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .result-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding: 1rem;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border-left: 4px solid #667eea;
        }

        .result-item:hover {
            transform: translateX(5px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .result-label {
            font-weight: 600;
            color: #495057;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .result-value {
            color: #212529;
            font-weight: 500;
            font-size: 1rem;
            text-align: right;
        }

        .status-confirmed {
            color: #28a745;
            font-weight: 700;
            background: #d4edda;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            border: 2px solid #c3e6cb;
        }

        .status-cancelled {
            color: #dc3545;
            font-weight: 700;
            background: #f8d7da;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            border: 2px solid #f5c6cb;
        }

        .not-found {
            text-align: center;
            color: #dc3545;
            padding: 2rem;
            background: #f8d7da;
            border-radius: 12px;
            border: 2px solid #f5c6cb;
            margin-top: 1rem;
            font-weight: 500;
        }

        .not-found i {
            font-size: 3rem;
            margin-bottom: 1rem;
            display: block;
        }

        .pnr-header {
            text-align: center;
            margin-bottom: 2rem;
            padding: 1rem;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 12px;
            color: white;
        }

        .pnr-header h4 {
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
            opacity: 0.9;
        }

        .pnr-number {
            font-size: 1.8rem;
            font-weight: 700;
            letter-spacing: 2px;
        }

        .flight-route {
            text-align: center;
            margin: 1.5rem 0;
            padding: 1rem;
            background: white;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }

        .route-arrow {
            font-size: 1.5rem;
            color: #667eea;
            margin: 0 1rem;
        }

        .city {
            font-size: 1.3rem;
            font-weight: 600;
            color: #333;
        }

        .flight-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-top: 1rem;
        }

        @media (max-width: 520px) {
            .container {
                width: 100%;
                padding: 2rem 1.5rem;
                margin: 20px;
            }
            
            .form-title {
                font-size: 1.7rem;
            }
            
            .flight-info {
                grid-template-columns: 1fr;
            }
        }

        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            justify-content: center;
        }

        .action-btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .action-btn.print {
            background: #28a745;
            color: white;
        }

        .action-btn.home {
            background: #6c757d;
            color: white;
        }

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="homepage.php" class="back-btn">
            <i class="fas fa-arrow-left"></i> Back to Home
        </a>
        
        <div class="search-icon">
            <i class="fas fa-search"></i>
        </div>
        <h1 class="form-title">PNR Enquiry</h1>
        
        <form method="POST" action="">
            <div class="input-group">
                <i class="fas fa-ticket-alt"></i>
                <input type="text" name="pnr" id="pnr" placeholder=" " required>
                <label for="pnr">PNR Number</label>
            </div>
            
            <button type="submit" class="btn">
                <i class="fas fa-search"></i> Check Status
            </button>
        </form>

        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $pnr = $_POST['pnr'];
            
            // Sample booking data
            $bookings = [
                'PNR123456' => [
                    'passenger_name' => 'John Doe',
                    'flight_number' => 'AI101',
                    'from' => 'Delhi',
                    'to' => 'Mumbai',
                    'departure_date' => '2024-01-15',
                    'departure_time' => '08:00',
                    'class' => 'Economy',
                    'status' => 'Confirmed'
                ],
                'PNR789012' => [
                    'passenger_name' => 'Jane Smith',
                    'flight_number' => '6E205',
                    'from' => 'Mumbai',
                    'to' => 'Delhi',
                    'departure_date' => '2024-01-16',
                    'departure_time' => '11:30',
                    'class' => 'Business',
                    'status' => 'Confirmed'
                ]
            ];
            
            if (array_key_exists($pnr, $bookings)) {
                $booking = $bookings[$pnr];
                $status_class = $booking['status'] == 'Confirmed' ? 'status-confirmed' : 'status-cancelled';
                
                echo '<div class="result">';
                echo '<div class="pnr-header">';
                echo '<h4>Booking Reference</h4>';
                echo '<div class="pnr-number">' . $pnr . '</div>';
                echo '</div>';
                
                echo '<div class="flight-route">';
                echo '<span class="city">' . $booking['from'] . '</span>';
                echo '<span class="route-arrow"><i class="fas fa-long-arrow-alt-right"></i></span>';
                echo '<span class="city">' . $booking['to'] . '</span>';
                echo '</div>';
                
                echo '<div class="flight-info">';
                echo '<div class="result-item"><span class="result-label">Passenger</span><span class="result-value">' . $booking['passenger_name'] . '</span></div>';
                echo '<div class="result-item"><span class="result-label">Flight No</span><span class="result-value">' . $booking['flight_number'] . '</span></div>';
                echo '<div class="result-item"><span class="result-label">Date</span><span class="result-value">' . date('M j, Y', strtotime($booking['departure_date'])) . '</span></div>';
                echo '<div class="result-item"><span class="result-label">Time</span><span class="result-value">' . $booking['departure_time'] . '</span></div>';
                echo '<div class="result-item"><span class="result-label">Class</span><span class="result-value">' . $booking['class'] . '</span></div>';
                echo '<div class="result-item"><span class="result-label">Status</span><span class="result-value ' . $status_class . '">' . $booking['status'] . '</span></div>';
                echo '</div>';
                
                echo '<div class="action-buttons">';
                echo '<a href="homepage.php" class="action-btn home"><i class="fas fa-home"></i> Home</a>';
                echo '<a href="#" class="action-btn print"><i class="fas fa-print"></i> Print</a>';
                echo '</div>';
                
                echo '</div>';
            } else {
                echo '<div class="not-found">';
                echo '<i class="fas fa-exclamation-triangle"></i>';
                echo '<div>PNR not found. Please check your PNR number.</div>';
                echo '</div>';
            }
        }
        ?>
    </div>
</body>
</html>