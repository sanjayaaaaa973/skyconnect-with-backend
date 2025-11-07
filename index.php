<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register & Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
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
            width: 450px;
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

        .auth-icon {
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

        .recover {
            text-align: right;
            margin-bottom: 1.5rem;
        }

        .recover a {
            text-decoration: none;
            color: #667eea;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .recover a:hover {
            color: #764ba2;
            text-decoration: underline;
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

        .or {
            text-align: center;
            margin: 1.5rem 0;
            color: #666;
            font-weight: 500;
            position: relative;
        }

        .or::before,
        .or::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 40%;
            height: 1px;
            background: #e1e5ee;
        }

        .or::before {
            left: 0;
        }

        .or::after {
            right: 0;
        }

        .icons {
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .icons i {
            color: #667eea;
            padding: 12px;
            border-radius: 12px;
            font-size: 1.3rem;
            cursor: pointer;
            border: 2px solid #e1e5ee;
            margin: 0 10px;
            transition: all 0.3s ease;
            background: white;
        }

        .icons i:hover {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
            border-color: #667eea;
        }

        .links {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 1rem;
            margin-top: 1.5rem;
        }

        .links p {
            color: #666;
            font-weight: 500;
        }

        button {
            color: #667eea;
            border: none;
            background: transparent;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            padding: 8px 16px;
            border-radius: 8px;
        }

        button:hover {
            color: #764ba2;
            background: rgba(102, 126, 234, 0.1);
            text-decoration: none;
        }

        .message {
            padding: 12px;
            margin-bottom: 1.5rem;
            border-radius: 10px;
            text-align: center;
            font-weight: 500;
        }

        .success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        @media (max-width: 480px) {
            .container {
                width: 95%;
                padding: 2rem 1.5rem;
                margin: 20px;
            }
            
            .form-title {
                font-size: 1.7rem;
            }
            
            .auth-icon {
                font-size: 2.5rem;
            }
            
            .links {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }
        }

        /* Password strength indicator */
        .password-strength {
            height: 4px;
            border-radius: 2px;
            margin-top: 5px;
            background: #e1e5ee;
            overflow: hidden;
        }

        .strength-weak { background: linear-gradient(90deg, #dc3545, #dc3545); width: 33%; }
        .strength-medium { background: linear-gradient(90deg, #ffc107, #ffc107); width: 66%; }
        .strength-strong { background: linear-gradient(90deg, #28a745, #28a745); width: 100%; }

        .terms {
            text-align: center;
            margin-top: 1rem;
            font-size: 0.9rem;
            color: #666;
        }

        .terms a {
            color: #667eea;
            text-decoration: none;
        }

        .terms a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <!-- Sign Up Container -->
    <div class="container" id="signup" style="display:none;">
        <div class="auth-icon">
            <i class="fas fa-user-plus"></i>
        </div>
        <h1 class="form-title">Create Account</h1>
        
        <?php if (isset($_GET['error'])): ?>
            <div class="message error">
                <?php echo htmlspecialchars($_GET['error']); ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['success'])): ?>
            <div class="message success">
                <?php echo htmlspecialchars($_GET['success']); ?>
            </div>
        <?php endif; ?>

        <form method="post" action="register.php">
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="fName" id="fName" placeholder=" " required>
                <label for="fName">First Name</label>
            </div>
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="lName" id="lName" placeholder=" " required>
                <label for="lName">Last Name</label>
            </div>
            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" id="email" placeholder=" " required>
                <label for="email">Email Address</label>
            </div>
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" id="password" placeholder=" " required onkeyup="checkPasswordStrength(this.value)">
                <label for="password">Password</label>
                <div class="password-strength" id="passwordStrength"></div>
            </div>
            <input type="submit" class="btn" value="Create Account" name="signUp">
        </form>

        <p class="or">or continue with</p>
        
        <div class="icons">
            <i class="fab fa-google" title="Sign up with Google"></i>
            <i class="fab fa-facebook" title="Sign up with Facebook"></i>
        </div>

        <div class="links">
            <p>Already have an account?</p>
            <button id="signInButton">Sign In</button>
        </div>

        <div class="terms">
            By creating an account, you agree to our <a href="#">Terms</a> and <a href="#">Privacy Policy</a>
        </div>
    </div>

    <!-- Sign In Container -->
    <div class="container" id="signIn">
        <div class="auth-icon">
            <i class="fas fa-sign-in-alt"></i>
        </div>
        <h1 class="form-title">Welcome Back</h1>
        
        <?php if (isset($_GET['login_error'])): ?>
            <div class="message error">
                <?php echo htmlspecialchars($_GET['login_error']); ?>
            </div>
        <?php endif; ?>

        <form method="post" action="register.php">
            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" id="loginEmail" placeholder=" " required>
                <label for="loginEmail">Email Address</label>
            </div>
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" id="loginPassword" placeholder=" " required>
                <label for="loginPassword">Password</label>
            </div>
            <p class="recover">
                <a href="#">Forgot your password?</a>
            </p>
            <input type="submit" class="btn" value="Sign In" name="signIn">
        </form>

        <p class="or">or continue with</p>
        
        <div class="icons">
            <i class="fab fa-google" title="Sign in with Google"></i>
            <i class="fab fa-facebook" title="Sign in with Facebook"></i>
        </div>

        <div class="links">
            <p>Don't have an account?</p>
            <button id="signUpButton">Sign Up</button>
        </div>
    </div>

    <script>
        // Toggle between Sign In and Sign Up
        document.getElementById('signUpButton').addEventListener('click', function() {
            document.getElementById('signIn').style.display = 'none';
            document.getElementById('signup').style.display = 'block';
        });

        document.getElementById('signInButton').addEventListener('click', function() {
            document.getElementById('signup').style.display = 'none';
            document.getElementById('signIn').style.display = 'block';
        });

        // Password strength indicator
        function checkPasswordStrength(password) {
            const strengthBar = document.getElementById('passwordStrength');
            let strength = 0;
            
            if (password.length >= 8) strength++;
            if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
            if (password.match(/\d/)) strength++;
            if (password.match(/[^a-zA-Z\d]/)) strength++;
            
            strengthBar.className = 'password-strength ';
            if (password.length === 0) {
                strengthBar.className = 'password-strength';
            } else if (strength <= 2) {
                strengthBar.className += 'strength-weak';
            } else if (strength === 3) {
                strengthBar.className += 'strength-medium';
            } else {
                strengthBar.className += 'strength-strong';
            }
        }

        // Add focus effects
        document.querySelectorAll('input').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('focused');
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.classList.remove('focused');
            });
        });
    </script>
</body>
</html>