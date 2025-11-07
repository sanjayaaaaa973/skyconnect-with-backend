<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Airline Management Dashboard</title>
    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:"poppins",sans-serif;
        }
        body{
            background-color: #c9d6ff;
            background:linear-gradient(to right,#e2e2e2,#c9d6ff);
        }
        .dashboard-container{
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
        }
        .header{
            background:#fff;
            padding: 2rem;
            border-radius:10px;
            box-shadow:0 20px 35px rgba(0,0,1,0.9);
            margin-bottom: 2rem;
            text-align: center;
        }
        .welcome-text{
            font-size: 2rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 0.5rem;
        }
        .subtitle{
            color: #666;
            font-size: 1.1rem;
        }
        .dashboard-grid{
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }
        .card{
            background:#fff;
            padding: 2rem;
            border-radius:10px;
            box-shadow:0 20px 35px rgba(0,0,1,0.9);
        }
        .card-title{
            font-size:1.5rem;
            font-weight:bold;
            text-align:center;
            padding-bottom:1.3rem;
            margin-bottom:1rem;
            border-bottom: 2px solid #e2e2e2;
            color: #333;
        }
        form{
            margin:0 1rem;
        }
        input, select{
            color:inherit;
            width:100%;
            background-color:transparent;
            border:none;
            border-bottom:1px solid #757575;
            padding-left:1.5rem;
            font-size:15px;
            margin-bottom: 2rem;
        }
        .input-group{
            padding:1% 0;
            position:relative;
        }
        .input-group i{
            position:absolute;
            color:black;
        }
        input:focus, select:focus{
            background-color: transparent;
            outline:transparent;
            border-bottom:2px solid hsl(327,90%,28%);
        }
        input::placeholder{
            color:transparent;
        }
        label{
            color:#757575;
            position:relative;
            left:1.2em;
            top:-1.3em;
            cursor:auto;
            transition:0.3s ease all;
        }
        input:focus~label,input:not(:placeholder-shown)~label,
        select:focus~label,select:not([value=""]):valid~label{
            top:-3em;
            color:hsl(327,90%,28%);
            font-size:15px;
        }
        .btn{
            font-size:1.1rem;
            padding:12px 0;
            border-radius:5px;
            outline:none;
            border:none;
            width:100%;
            background:rgb(125,125,235);
            color:white;
            cursor:pointer;
            transition:0.9s;
            margin-top: 1rem;
        }
        .btn:hover{
            background:#07001f;
        }
        .result{
            margin-top: 2rem;
            padding: 1.5rem;
            border-radius: 5px;
            background: #f8f9fa;
            border-left: 4px solid rgb(125,125,235);
        }
        .result h4{
            color: #333;
            margin-bottom: 1rem;
            text-align: center;
        }
        .result-item{
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
            padding: 0.5rem;
            border-bottom: 1px solid #ddd;
        }
        .result-label{
            font-weight: bold;
            color: #555;
        }
        .result-value{
            color: #333;
        }
        .status-confirmed{
            color: green;
            font-weight: bold;
        }
        .status-cancelled{
            color: red;
            font-weight: bold;
        }
        .not-found{
            text-align: center;
            color: #dc3545;
            padding: 1rem;
            background: #f8d7da;
            border-radius: 5px;
            margin-top: 1rem;
        }
        .success-message{
            text-align: center;
            color: #155724;
            padding: 1rem;
            background: #d4edda;
            border-radius: 5px;
            margin-top: 1rem;
            border: 1px solid #c3e6cb;
        }
        .logout-btn{
            position: absolute;
            top: 20px;
            right: 20px;
            background: #dc3545;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }
        .logout-btn:hover{
            background: #c82333;
        }
        .nav-buttons{
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            justify-content: center;
        }
        .nav-btn{
            background: rgb(125,125,235);
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            transition: 0.9s;
        }
        .nav-btn:hover{
            background: #07001f;
        }
    </style>
</head>
<body>
    <a href="logout.php" class="logout-btn">Logout</a>
    
    <div class="dashboard-container">
        <div class="header">
            <div class="welcome-text">Welcome to Airline Management System</div>
            <div class="subtitle">Manage your flights and bookings in one place</div>
        </div>

        <div class="nav-buttons">
            <a href="flight_schedule.php" class="nav-btn">Flight Schedule</a>
            <a href="booking.php" class="nav-btn">New Booking</a>
            <a href="pnr_enquiry.php" class="nav-btn">PNR Enquiry</a>
        </div>

        <div class="dashboard-grid">
            <!-- Flight Booking Card -->
            <div class="card">
                <div class="card-title">Book a Flight</div>
                <form method="POST" action="">
                    <div class="input-group">
                        <i class="fas fa-user"></i>
                        <input type="text" name="passenger_name" id="passenger_name" placeholder="Passenger Name" required>
                        <label for="passenger_name">Passenger Name</label>
                    </div>
                    
                    <div class="input-group">
                        <i class="fas fa-plane"></i>
                        <input type="text" name="flight_number" id="flight_number" placeholder="Flight Number" required>
                        <label for="flight_number">Flight Number</label>
                    </div>
                    
                    <div class="input-group">
                        <i class="fas fa-calendar"></i>
                        <input type="date" name="departure_date" id="departure_date" required>
                        <label for="departure_date">Departure Date</label>
                    </div>
                    
                    <div class="input-group">
                        <i class="fas fa-chair"></i>
                        <select name="class" id="class" required>
                            <option value=""></option>
                            <option value="Economy">Economy</option>
                            <option value="Business">Business</option>
                            <option value="First Class">First Class</option>
                        </select>
                        <label for="class">Class</label>
                    </div>
                    
                    <div class="input-group">
                        <i class="fas fa-users"></i>
                        <input type="number" name="passengers" id="passengers" placeholder="Number of Passengers" min="1" max="10" required>
                        <label for="passengers">Number of Passengers</label>
                    </div>
                    
                    <button type="submit" name="book_flight" class="btn">Book Flight</button>
                </form>

                <?php
                if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['book_flight'])) {
                    $passenger_name = $_POST['passenger_name'];
                    $flight_number = $_POST['flight_number'];
                    $departure_date = $_POST['departure_date'];
                    $class = $_POST['class'];
                    $passengers = $_POST['passengers'];
                    
                    // Generate PNR
                    $pnr = "PNR" . rand(100000, 999999);
                    
                    echo "<div class='success-message'>";
                    echo "<h4>Booking Confirmed!</h4>";
                    echo "<div class='result-item'><span class='result-label'>PNR:</span><span class='result-value'>$pnr</span></div>";
                    echo "<div class='result-item'><span class='result-label'>Passenger:</span><span class='result-value'>$passenger_name</span></div>";
                    echo "<div class='result-item'><span class='result-label'>Flight:</span><span class='result-value'>$flight_number</span></div>";
                    echo "<div class='result-item'><span class='result-label'>Date:</span><span class='result-value'>$departure_date</span></div>";
                    echo "<div class='result-item'><span class='result-label'>Class:</span><span class='result-value'>$class</span></div>";
                    echo "<div class='result-item'><span class='result-label'>Passengers:</span><span class='result-value'>$passengers</span></div>";
                    echo "</div>";
                }
                ?>
            </div>

            <!-- PNR Enquiry Card -->
            <div class="card">
                <div class="card-title">PNR Enquiry</div>
                <form method="POST" action="">
                    <div class="input-group">
                        <i class="fas fa-ticket-alt"></i>
                        <input type="text" name="pnr_number" id="pnr_number" placeholder="Enter PNR Number" required>
                        <label for="pnr_number">PNR Number</label>
                    </div>
                    
                    <button type="submit" name="check_pnr" class="btn">Check Status</button>
                </form>

                <?php
                if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['check_pnr'])) {
                    $pnr = $_POST['pnr_number'];
                    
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
                        echo '<h4>Booking Details</h4>';
                        echo '<div class="result-item"><span class="result-label">PNR:</span><span class="result-value">' . $pnr . '</span></div>';
                        echo '<div class="result-item"><span class="result-label">Passenger:</span><span class="result-value">' . $booking['passenger_name'] . '</span></div>';
                        echo '<div class="result-item"><span class="result-label">Flight:</span><span class="result-value">' . $booking['flight_number'] . '</span></div>';
                        echo '<div class="result-item"><span class="result-label">Route:</span><span class="result-value">' . $booking['from'] . ' to ' . $booking['to'] . '</span></div>';
                        echo '<div class="result-item"><span class="result-label">Date:</span><span class="result-value">' . $booking['departure_date'] . '</span></div>';
                        echo '<div class="result-item"><span class="result-label">Time:</span><span class="result-value">' . $booking['departure_time'] . '</span></div>';
                        echo '<div class="result-item"><span class="result-label">Class:</span><span class="result-value">' . $booking['class'] . '</span></div>';
                        echo '<div class="result-item"><span class="result-label">Status:</span><span class="result-value ' . $status_class . '">' . $booking['status'] . '</span></div>';
                        echo '</div>';
                    } else {
                        echo '<div class="not-found">PNR not found. Please check your PNR number.</div>';
                    }
                }
                ?>
            </div>
        </div>
    </div>
    
    <script src="https://kit.fontawesome.com/your-fontawesome-kit.js"></script>
</body>
</html>