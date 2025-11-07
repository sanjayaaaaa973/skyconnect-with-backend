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
    <title>Flight Schedule</title>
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
            padding: 20px;
        }

        .container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            width: 95%;
            max-width: 1200px;
            padding: 2rem;
            margin: 20px auto;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .header-section {
            text-align: center;
            margin-bottom: 2rem;
            padding: 1rem;
        }

        .schedule-icon {
            font-size: 3rem;
            color: #667eea;
            margin-bottom: 1rem;
        }

        .form-title {
            font-size: 2rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 0.5rem;
        }

        .subtitle {
            color: #666;
            font-size: 1rem;
        }

        .search-form {
            background: #f8f9ff;
            padding: 1.5rem;
            border-radius: 15px;
            margin-bottom: 2rem;
            border: 1px solid #e1e5ee;
        }

        .search-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr auto;
            gap: 15px;
            align-items: end;
        }

        .input-group {
            position: relative;
        }

        .input-group i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #667eea;
        }

        input {
            width: 100%;
            padding: 12px 12px 12px 40px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: white;
            font-size: 14px;
        }

        input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 2px rgba(102, 126, 234, 0.1);
        }

        .btn {
            padding: 12px 25px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn:hover {
            background: #5a6fd8;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            margin-bottom: 1rem;
            font-size: 14px;
        }

        .back-btn:hover {
            background: #5a6268;
        }

        .schedule-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .schedule-table thead {
            background: #667eea;
        }

        .schedule-table th {
            padding: 1rem;
            text-align: left;
            color: white;
            font-weight: 500;
            font-size: 14px;
        }

        .schedule-table td {
            padding: 1rem;
            border-bottom: 1px solid #f1f1f1;
            font-size: 14px;
        }

        .schedule-table tbody tr:hover {
            background: #f8f9ff;
        }

        .status-on-time {
            color: #28a745;
            font-weight: 500;
            background: #f0fff4;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
        }

        .status-delayed {
            color: #dc3545;
            font-weight: 500;
            background: #fff0f0;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
        }

        .no-flights {
            text-align: center;
            padding: 3rem;
            color: #666;
        }

        .no-flights i {
            font-size: 2rem;
            margin-bottom: 1rem;
            color: #667eea;
        }

        .flight-number {
            font-weight: 600;
            color: #667eea;
        }

        .results-count {
            text-align: center;
            margin-bottom: 1rem;
            color: #666;
            font-size: 14px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                padding: 1rem;
                width: 98%;
            }

            .search-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }

            .schedule-table {
                font-size: 12px;
            }

            .schedule-table th,
            .schedule-table td {
                padding: 0.8rem 0.5rem;
            }

            .form-title {
                font-size: 1.5rem;
            }

            .schedule-icon {
                font-size: 2.5rem;
            }
        }

        @media (max-width: 480px) {
            .schedule-table {
                display: block;
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header-section">
            <div class="schedule-icon">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <h1 class="form-title">Flight Schedule</h1>
            <p class="subtitle">Find and book your perfect flight</p>
        </div>

        <a href="homepage.php" class="back-btn">
            <i class="fas fa-arrow-left"></i> Back to Home
        </a>
        
        <form method="GET" action="" class="search-form">
            <div class="search-grid">
                <div class="input-group">
                    <i class="fas fa-plane-departure"></i>
                    <input type="text" name="from" id="from" placeholder="From city" value="<?php echo $_GET['from'] ?? ''; ?>">
                </div>
                
                <div class="input-group">
                    <i class="fas fa-plane-arrival"></i>
                    <input type="text" name="to" id="to" placeholder="To city" value="<?php echo $_GET['to'] ?? ''; ?>">
                </div>
                
                <div class="input-group">
                    <i class="fas fa-calendar-day"></i>
                    <input type="date" name="date" id="date" value="<?php echo $_GET['date'] ?? ''; ?>">
                </div>
                
                <button type="submit" class="btn">
                    <i class="fas fa-search"></i> Search
                </button>
            </div>
        </form>

        <div class="schedule-results">
            <?php
            // Sample flight data
            $flights = [
                ['AI101', 'Air India', 'Delhi (DEL)', 'Mumbai (BOM)', '08:00', '10:00', 'On Time'],
                ['6E205', 'IndiGo', 'Mumbai (BOM)', 'Delhi (DEL)', '11:30', '13:30', 'On Time'],
                ['SG307', 'SpiceJet', 'Bangalore (BLR)', 'Delhi (DEL)', '14:15', '16:45', 'Delayed'],
                ['UK409', 'Vistara', 'Delhi (DEL)', 'Chennai (MAA)', '09:45', '12:15', 'On Time'],
                ['AI505', 'Air India', 'Kolkata (CCU)', 'Mumbai (BOM)', '16:30', '19:00', 'On Time'],
                ['G8123', 'Go First', 'Hyderabad (HYD)', 'Bangalore (BLR)', '07:15', '08:30', 'On Time'],
                ['6E789', 'IndiGo', 'Chennai (MAA)', 'Kolkata (CCU)', '13:45', '16:00', 'On Time']
            ];

            $filtered_flights = $flights;
            
            // Apply filters
            if (isset($_GET['from']) && !empty($_GET['from'])) {
                $filtered_flights = array_filter($filtered_flights, function($flight) {
                    return stripos($flight[2], $_GET['from']) !== false;
                });
            }
            
            if (isset($_GET['to']) && !empty($_GET['to'])) {
                $filtered_flights = array_filter($filtered_flights, function($flight) {
                    return stripos($flight[3], $_GET['to']) !== false;
                });
            }

            if (!empty($filtered_flights)) {
                echo '<div class="results-count">';
                echo 'Found ' . count($filtered_flights) . ' flight(s)';
                echo '</div>';
            }
            ?>
            
            <table class="schedule-table">
                <thead>
                    <tr>
                        <th>Flight</th>
                        <th>Airline</th>
                        <th>From</th>
                        <th>To</th>
                        <th>Departure</th>
                        <th>Arrival</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (empty($filtered_flights)) {
                        echo '<tr><td colspan="7" class="no-flights">';
                        echo '<i class="fas fa-plane-slash"></i>';
                        echo '<br>No flights found matching your criteria.';
                        echo '</td></tr>';
                    } else {
                        foreach ($filtered_flights as $flight) {
                            $status_class = $flight[6] == 'On Time' ? 'status-on-time' : 'status-delayed';
                            
                            echo "<tr>";
                            echo "<td><span class='flight-number'>{$flight[0]}</span></td>";
                            echo "<td>{$flight[1]}</td>";
                            echo "<td>{$flight[2]}</td>";
                            echo "<td>{$flight[3]}</td>";
                            echo "<td>{$flight[4]}</td>";
                            echo "<td>{$flight[5]}</td>";
                            echo "<td><span class='{$status_class}'>{$flight[6]}</span></td>";
                            echo "</tr>";
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // Set minimum date to today
        document.getElementById('date').min = new Date().toISOString().split('T')[0];
        
        // Simple focus effect
        document.querySelectorAll('input').forEach(input => {
            input.addEventListener('focus', function() {
                this.style.borderColor = '#667eea';
                this.style.boxShadow = '0 0 0 2px rgba(102, 126, 234, 0.2)';
            });
            
            input.addEventListener('blur', function() {
                this.style.borderColor = '#ddd';
                this.style.boxShadow = 'none';
            });
        });
    </script>
</body>
</html>