<?php
// Start the session at the very top. MUST BE ON LINE 1.
session_start(); 

// Check if already logged in (using the session variable from authenticate.php)
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AMS - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/@sweetalert2/theme-dark@5/dark.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    
    <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #0f0c29;
            position: relative;
            overflow: hidden;
        }

        .background {
            position: fixed;
            width: 100vw;
            height: 100vh;
            top: 0;
            left: 0;
            background: linear-gradient(45deg, #24243e, #0f0c29, #302b63);
            background-size: 400% 400%;
            animation: gradient 15s ease infinite;
        }

        @keyframes gradient {
            0% { background-position: 0% 50% }
            50% { background-position: 100% 50% }
            100% { background-position: 0% 50% }
        }

        #particles-js {
            position: fixed;
            width: 100%;
            height: 100%;
            z-index: 1;
        }

        .floating-elements {
            position: fixed;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
        }

        .floating-element {
            position: absolute;
            color: rgba(255, 255, 255, 0.1);
            font-size: 3rem;
            animation: float 20s linear infinite;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0) translateX(0) rotate(0deg) scale(1);
                opacity: 0;
            }
            25% {
                transform: translateY(-100px) translateX(100px) rotate(180deg) scale(1.5);
                opacity: 0.5;
            }
            50% {
                transform: translateY(-200px) translateX(200px) rotate(360deg) scale(1);
                opacity: 0;
            }
        }

        .login-container {
            position: relative;
            z-index: 2;
            width: 400px;
            padding: 40px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            transform-style: preserve-3d;
            perspective: 1000px;
            animation: container-appear 1s ease forwards;
        }

        @keyframes container-appear {
            from {
                opacity: 0;
                transform: translateY(100px) rotateX(-10deg);
            }
            to {
                opacity: 1;
                transform: translateY(0) rotateX(0);
            }
        }

        .login-container::before {
            content: '';
            position: absolute;
            top: -1px;
            left: -1px;
            right: -1px;
            bottom: -1px;
            background: linear-gradient(45deg, #ff00ea, #00aaff);
            border-radius: 24px;
            z-index: -1;
            opacity: 0.13;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            color: white;
            padding: 15px;
            transition: all 0.3s ease;
        }
        
        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.5);
            box-shadow: 0 0 20px rgba(255,255,255,0.1);
            color: white;
        }

        .login-btn {
            background: linear-gradient(45deg, #ff00ea, #00aaff);
            border: none;
            padding: 15px;
            border-radius: 12px;
            font-weight: 600;
            letter-spacing: 1px;
            transform-style: preserve-3d;
            transition: all 0.3s ease;
        }

        .login-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        .logo-container {
            margin-bottom: 30px;
            text-align: center;
        }

        .icon-container {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px;
            position: relative;
            animation: iconFloat 3s ease-in-out infinite;
        }

        .icon-circle {
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            border: 3px solid rgba(255,255,255,0.2);
            border-top-color: #00aaff;
            border-right-color: #ff00ea;
            animation: spinIcon 3s linear infinite;
        }

        .icon-inner {
            position: absolute;
            width: 60%;
            height: 60%;
            top: 20%;
            left: 20%;
            background: linear-gradient(45deg, #ff00ea, #00aaff);
            border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
            animation: morphIcon 5s ease-in-out infinite;
        }

        @keyframes iconFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        @keyframes spinIcon {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        @keyframes morphIcon {
            0%, 100% { border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%; }
            50% { border-radius: 70% 30% 30% 70% / 70% 70% 30% 30%; }
        }

        h2 {
            color: white;
            font-weight: 600;
            margin-bottom: 30px;
            text-align: center;
            text-shadow: 0 0 10px rgba(255,255,255,0.3);
        }

        .form-label {
            color: rgba(255,255,255,0.8);
            font-weight: 500;
            margin-bottom: 8px;
        }
    </style>
</head>
<body>
    <div class="background"></div>
    <div id="particles-js"></div>
    <div class.floating-elements">
        <div class="floating-element" style="top: 10%; left: 10%;">⚡</div>
        <div class="floating-element" style="top: 20%; left: 80%;">🌟</div>
        <div class="floating-element" style="top: 60%; left: 15%;">✨</div>
        <div class="floating-element" style="top: 70%; left: 70%;">⭐</div>
        <div class="floating-element" style="top: 40%; left: 40%;">💫</div>
    </div>

    <div class="login-container">
        <div class="logo-container">
            <div class="icon-container">
                <div class="icon-circle"></div>
                <div class="icon-inner"></div>
            </div>
            <h2 style="color: white; margin: 0;">AMS LOGIN</h2>
        </div>
        
        <form id="loginForm" method="POST">
            <div class="mb-4">
                <label class="form-label">Username or Email</label>
                <input type="text" class="form-control" name="username" placeholder="Enter your username or email" required autocomplete="username">
            </div>
          <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" class="form-control" name="password" placeholder="Enter your password" required autocomplete="current-password">
            </div>
            <button type="submit" class="btn btn-primary w-100 login-btn">
                Sign In
            </button>
        </form>
    </div>

    <script>
        // Initialize particles.js
        particlesJS('particles-js', {
            particles: {
                number: { value: 80, density: { enable: true, value_area: 800 } },
                color: { value: '#ffffff' },
                shape: { type: 'circle' },
                opacity: { value: 0.5, random: true },
                size: { value: 3, random: true },
                move: { enable: true, speed: 3, direction: 'none', random: true }
            }
        });

        // Login form submission
        document.getElementById('loginForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const submitButton = this.querySelector('.login-btn');
            submitButton.disabled = true;
            submitButton.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Signing In...';
            
            try {
                const response = await fetch('authenticate.php', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Login Successful!',
                        text: 'Redirecting to your dashboard...',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = data.redirect;
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Login Failed',
                        text: data.message,
                    });
                    submitButton.disabled = false;
                    submitButton.innerHTML = 'Sign In';
                }
            } catch (error) {
                console.error('Login error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'An error occurred. Please try again.',
                });
                submitButton.disabled = false;
                submitButton.innerHTML = 'Sign In';
            }
        });
    </script>
</DOCKYPE>
</html>