<?php
// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Set session path for InfinityFree
ini_set('session.save_path', '/tmp');
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

include("connect.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flight Booking</title>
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

        .flight-icon {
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

        input, select {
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

        input:focus, select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.2);
            transform: translateY(-2px);
        }

        input:focus + label, 
        input:not(:placeholder-shown) + label,
        select:focus + label,
        select:not([value=""]):valid + label {
            top: -12px;
            left: 10px;
            font-size: 12px;
            color: #667eea;
            background: #fff;
            padding: 0 8px;
            font-weight: 600;
        }

        input:focus ~ i,
        select:focus ~ i {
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
            display: inline-block;
            margin-top: 1rem;
            padding: 10px 20px;
            background: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .back-btn:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }

        @media (max-width: 480px) {
            .container {
                width: 95%;
                padding: 2rem 1.5rem;
            }
            
            .form-title {
                font-size: 1.7rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="flight-icon">
            <i class="fas fa-plane-departure"></i>
        </div>
        <h1 class="form-title">Flight Booking</h1>
        
        <form method="POST" action="process_booking.php">
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="passenger_name" id="passenger_name" placeholder=" " required>
                <label for="passenger_name">Passenger Name</label>
            </div>
            
            <div class="input-group">
                <i class="fas fa-plane"></i>
                <input type="text" name="flight_number" id="flight_number" placeholder=" " required>
                <label for="flight_number">Flight Number</label>
            </div>
            
            <div class="input-group">
                <i class="fas fa-calendar-alt"></i>
                <input type="date" name="departure_date" id="departure_date" required>
                <label for="departure_date">Departure Date</label>
            </div>
            
            <div class="input-group">
                <i class="fas fa-chair"></i>
                <select name="class" id="class" required>
                    <option value=""></option>
                    <option value="Economy">Economy Class</option>
                    <option value="Business">Business Class</option>
                    <option value="First">First Class</option>
                </select>
                <label for="class">Travel Class</label>
            </div>
            
            <div class="input-group">
                <i class="fas fa-users"></i>
                <input type="number" name="passengers" id="passengers" placeholder=" " min="1" max="10" required>
                <label for="passengers">Number of Passengers</label>
            </div>
            
            <button type="submit" class="btn">
                <i class="fas fa-ticket-alt"></i> Book Flight Now
            </button>
        </form>
        
        <div style="text-align: center; margin-top: 1rem;">
            <a href="homepage.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back to Home
            </a>
        </div>
    </div>

    <script>
        // Add today's date as min date for departure
        document.getElementById('departure_date').min = new Date().toISOString().split('T')[0];
        
        // Add smooth interactions
        document.querySelectorAll('input, select').forEach(element => {
            element.addEventListener('focus', function() {
                this.parentElement.classList.add('focused');
            });
            
            element.addEventListener('blur', function() {
                this.parentElement.classList.remove('focused');
            });
        });
    </script>
</body>
</html>