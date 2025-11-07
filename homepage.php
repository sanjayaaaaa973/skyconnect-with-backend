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

include("connect.php");

// Get user data
$email = $_SESSION['email'];
$query = mysqli_query($conn, "SELECT users.* FROM `users` WHERE users.email='$email'");
$user = mysqli_fetch_array($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage - Airplane System</title>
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
            width: 90%;
            max-width: 1000px;
            padding: 3rem;
            border-radius: 25px;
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

        .welcome-section {
            margin-bottom: 3rem;
            padding: 2rem;
        }

        .welcome-icon {
            font-size: 4rem;
            color: #667eea;
            margin-bottom: 1rem;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .welcome-text {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1.2;
        }

        .user-name {
            color: #764ba2;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .subtitle {
            font-size: 1.2rem;
            color: #666;
            margin-bottom: 2rem;
            font-weight: 400;
        }

        .booking-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 25px;
            margin: 3rem 0;
        }

        .option-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9ff 100%);
            border: 2px solid #e1e5ee;
            border-radius: 20px;
            padding: 2.5rem 1.5rem;
            text-align: center;
            text-decoration: none;
            color: #333;
            transition: all 0.4s ease;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }

        .option-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .option-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(102, 126, 234, 0.3);
            border-color: #667eea;
        }

        .option-card:hover::before {
            transform: scaleX(1);
        }

        .option-card:hover .option-icon {
            transform: scale(1.1);
            color: #667eea;
        }

        .option-card:hover .option-title {
            color: #667eea;
        }

        .option-icon {
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
            display: block;
        }

        .option-title {
            font-size: 1.4rem;
            font-weight: 600;
            margin-bottom: 0.8rem;
            color: #333;
            transition: all 0.3s ease;
        }

        .option-desc {
            font-size: 0.9rem;
            color: #666;
            line-height: 1.5;
        }

        .logout-section {
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 2px solid #e1e5ee;
        }

        .logout-btn {
            padding: 14px 35px;
            font-size: 1.1rem;
            font-weight: 600;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #dc3545, #c82333);
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(220, 53, 69, 0.4);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.7rem;
        }

        .logout-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(220, 53, 69, 0.6);
            background: linear-gradient(135deg, #c82333, #a71e2a);
        }

        .user-info {
            background: linear-gradient(135deg, #f8f9ff, #eef1ff);
            padding: 1.5rem;
            border-radius: 15px;
            margin: 2rem 0;
            border-left: 4px solid #667eea;
        }

        .user-email {
            color: #666;
            font-size: 1rem;
            margin-top: 0.5rem;
        }

        @media (max-width: 768px) {
            .container {
                width: 95%;
                padding: 2rem 1.5rem;
            }
            
            .welcome-text {
                font-size: 2.2rem;
            }
            
            .booking-options {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .option-card {
                padding: 2rem 1rem;
            }
        }

        @media (max-width: 480px) {
            .welcome-text {
                font-size: 1.8rem;
            }
            
            .welcome-icon {
                font-size: 3rem;
            }
            
            .option-icon {
                font-size: 2.8rem;
            }
            
            .option-title {
                font-size: 1.2rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="welcome-section">
            <div class="welcome-icon">
                <i class="fas fa-plane"></i>
            </div>
            <h1 class="welcome-text">
                Hello <span class="user-name"><?php echo $user['firstName'] . ' ' . $user['lastName']; ?></span> :)
            </h1>
            <p class="subtitle">Welcome to your flight booking dashboard</p>
            
            <div class="user-info">
                <p class="user-email">
                    <i class="fas fa-envelope"></i> 
                    <?php echo $email; ?>
                </p>
            </div>
        </div>

        <!-- Flight Booking Options -->
        <div class="booking-options">
            <a href="booking.php" class="option-card">
                <div class="option-icon">✈️</div>
                <div class="option-title">Flight Booking</div>
                <p class="option-desc">Book new flights with best deals</p>
            </a>
            
            <a href="pnr_enquiry.php" class="option-card">
                <div class="option-icon">🔍</div>
                <div class="option-title">PNR Inquiry</div>
                <p class="option-desc">Check your booking status</p>
            </a>
            
            <a href="flight_schedule.php" class="option-card">
                <div class="option-icon">🎫</div>
                <div class="option-title">Flight Schedule</div>
                <p class="option-desc">View flight timings & availability</p>
            </a>
        </div>

        <div class="logout-section">
            <a href="logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>

    <script>
        // Add some interactive effects
        document.querySelectorAll('.option-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-10px) scale(1.02)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });
    </script>
</body>
</html>