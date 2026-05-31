<?php
session_start();
// If user is already logged in, redirect to home page
if (isset($_SESSION['user_id']) && isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header("Location: ../../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login / Signup - Skin Care</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #8f8787, #d4a4a4);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .auth-container {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
        }
        .form-box {
            width: 400px;
            padding: 40px;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
        }
        .tabs {
            display: flex;
            margin-bottom: 30px;
            border-radius: 10px;
            overflow: hidden;
        }
        .tab {
            flex: 1;
            padding: 12px 0;
            text-align: center;
            cursor: pointer;
            font-weight: 600;
            background: #f0f0f0;
            border: none;
            transition: all 0.3s ease;
        }
        .tab.active {
            background: linear-gradient(90deg, #6B73FF, #d4a4a4);
            color: #fff;
        }
        .form {
            display: none;
        }
        .form.active {
            display: block;
        }
        .form h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
        .form input {
            width: 100%;
            margin-bottom: 15px;
            padding: 12px 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
            box-sizing: border-box;
            font-size: 16px;
        }
        .form input:focus {
            outline: none;
            border-color: #6B73FF;
            box-shadow: 0 0 5px rgba(107, 115, 255, 0.3);
        }
        .btn-auth {
            width: 100%;
            padding: 12px;
            background: linear-gradient(90deg, #6B73FF, #d4a4a4);
            border: none;
            color: white;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .btn-auth:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }
        .error-text {
            color: #d9534f;
            font-size: 14px;
            margin-bottom: 10px;
            text-align: center;
            min-height: 20px;
        }
        .success-text {
            color: #28a745;
            font-size: 14px;
            margin-bottom: 10px;
            text-align: center;
            min-height: 20px;
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="form-box">
            <div class="tabs">
                <button id="loginTab" class="tab active" onclick="showLogin()">Login</button>
                <button id="signupTab" class="tab" onclick="showSignup()">Signup</button>
            </div>

            <div id="loginForm" class="form active">
                <h2>Login</h2>
                <div id="loginMessage" class="error-text"></div>
                <input type="email" id="loginEmail" placeholder="Email" required>
                <input type="password" id="loginPassword" placeholder="Password" required>
                <button class="btn-auth" onclick="loginUser()">Login</button>
            </div>

            <div id="signupForm" class="form">
                <h2>Signup</h2>
                <div id="signupMessage" class="error-text"></div>
                <input type="text" id="signupName" placeholder="Full Name" required>
                <input type="email" id="signupEmail" placeholder="Email" required>
                <input type="password" id="signupPassword" placeholder="Password" required>
                <button class="btn-auth" onclick="signupUser()">Signup</button>
            </div>
        </div>
    </div>

    <script>
        const API_BASE = '../Backend/';

        function showMessage(elementId, message, isError = true) {
            const element = document.getElementById(elementId);
            element.textContent = message;
            element.className = isError ? 'error-text' : 'success-text';
        }

        function clearMessages() {
            showMessage('loginMessage', '');
            showMessage('signupMessage', '');
        }

        function showLogin() {
            document.getElementById("loginTab").classList.add("active");
            document.getElementById("signupTab").classList.remove("active");
            document.getElementById("loginForm").classList.add("active");
            document.getElementById("signupForm").classList.remove("active");
            clearMessages();
        }

        function showSignup() {
            document.getElementById("signupTab").classList.add("active");
            document.getElementById("loginTab").classList.remove("active");
            document.getElementById("signupForm").classList.add("active");
            document.getElementById("loginForm").classList.remove("active");
            clearMessages();
        }

        async function signupUser() {
            const name = document.getElementById("signupName").value.trim();
            const email = document.getElementById("signupEmail").value.trim();
            const password = document.getElementById("signupPassword").value;
            
            if (!name || !email || !password) {
                showMessage('signupMessage', 'All fields are required.');
                return;
            }
            
            if (password.length < 6) {
                showMessage('signupMessage', 'Password must be at least 6 characters.');
                return;
            }
            
            if (!validateEmail(email)) {
                showMessage('signupMessage', 'Please enter a valid email address.');
                return;
            }
            
            try {
                const response = await fetch(API_BASE + 'login_signup.php', {
                    method: 'POST',
                    headers: { 
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ 
                        action: 'register', 
                        name: name, 
                        email: email, 
                        password: password 
                    })
                });
                
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                
                const result = await response.json();
                
                if (result.success) {
                    showMessage('signupMessage', 'Registration successful! Please login.', false);
                    // Clear form
                    document.getElementById("signupName").value = "";
                    document.getElementById("signupEmail").value = "";
                    document.getElementById("signupPassword").value = "";
                    // Switch to login after 2 seconds
                    setTimeout(() => {
                        showLogin();
                    }, 2000);
                } else {
                    showMessage('signupMessage', result.message);
                }
            } catch (error) {
                console.error('Registration error:', error);
                showMessage('signupMessage', 'Registration failed. Please try again.');
            }
        }

        async function loginUser() {
            const email = document.getElementById("loginEmail").value.trim();
            const password = document.getElementById("loginPassword").value;
            
            if (!email || !password) {
                showMessage('loginMessage', 'Email and password are required.');
                return;
            }
            
            try {
                const response = await fetch(API_BASE + 'login_signup.php', {
                    method: 'POST',
                    headers: { 
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ 
                        action: 'login', 
                        email: email, 
                        password: password 
                    })
                });
                
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                
                const result = await response.json();
                
                if (result.success) {
                    showMessage('loginMessage', 'Login successful! Redirecting...', false);
                    // Redirect to home page after 1 second
                    setTimeout(() => {
                        window.location.href = '../pages/index.php';
                    }, 1000);
                } else {
                    showMessage('loginMessage', result.message);
                }
            } catch (error) {
                console.error('Login error:', error);
                showMessage('loginMessage', 'Login failed. Please check your connection and try again.');
            }
        }

        function validateEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }

        // Enter key support
        document.getElementById('signupPassword').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') signupUser();
        });
        
        document.getElementById('loginPassword').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') loginUser();
        });

        // Clear messages when user starts typing.php
        document.querySelectorAll('input').forEach(input => {
            input.addEventListener('input', clearMessages);
        });
    </script>
</body>
</html>