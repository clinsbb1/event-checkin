<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lala-Land Checkin - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

       <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">


    <style>
        body, html {
            height: 100%;
            margin: 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: 'Poppins', sans-serif;
            background-color: #6a6cd0;
        }
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 25px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            overflow: hidden;
            max-width: 420px;
            width: 100%;
            backdrop-filter: blur(10px);
        }
        .logo-section {
            background: linear-gradient(45deg, #ff6b6b, #feca57, #48dbfb, #ff9ff3);
            padding: 40px 20px;
            text-align: center;
            position: relative;
        }
        .logo-section::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: repeating-conic-gradient(from 0deg at 50% 50%, 
                rgba(255,255,255,0.1) 0deg, transparent 20deg, 
                transparent 30deg, rgba(255,255,255,0.1) 40deg);
            /* animation: rotate 20s linear infinite; */
        }
        @keyframes rotate {
            100% { transform: rotate(360deg); }
        }
        .logo-text {
            font-size: 3.2rem;
            font-weight: 900;
            background: linear-gradient(90deg, #4a6cf7, #ff6b6b, #feca57, #48dbfb, #9c88ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            position: relative;
            z-index: 2;
            text-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .sparkle {
            position: absolute;
            font-size: 1.5rem;
            animation: sparkle 3s infinite; 
        }
        .sparkle:nth-child(1) { top: 20%; left: 15%; color: #feca57; animation-delay: 0s; }
        .sparkle:nth-child(2) { top: 25%; right: 20%; color: #ff6b6b; animation-delay: 1s; }
        .sparkle:nth(3) { bottom: 30%; left: 20%; color: #48dbfb; animation-delay: 2s; }
        .sparkle:nth(4) { bottom: 20%; right: 15%; color: #9c88ff; animation-delay: 0.5s; }
        @keyframes sparkle {
            0%,100% { transform: scale(1) rotate(0deg); opacity: 0.8; }
            50% { transform: scale(1.4) rotate(180deg); opacity: 1; }
        }
        .card-body {
            padding: 40px 30px;
        }
        .form-control {
            border-radius: 15px;
            padding: 12px 20px;
            border: 2px solid #e9ecef;
            transition: all 0.3s;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
        }
        .btn-login {
            border-radius: 50px;
            padding: 12px;
            font-weight: 600;
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            transition: all 0.4s;
        }
        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.4);
        }
        .event-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            background: rgba(255,255,255,0.9);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            color: #6c757d;
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;900&display=swap" rel="stylesheet">
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="logo-section position-relative">
                <div class="position-relative d-inline-block">
                    <center><img src="logo1.jpg" style="width:100px; border-radius:50%" /></center>
                    <h1 class="logo-text mb-0">CHECKIN</h1>
                    <i class="bi bi-stars sparkle"></i>
                    <i class="bi bi-star-fill sparkle"></i>
                    <i class="bi bi-star sparkle"></i>
                    <i class="bi bi-star-half sparkle"></i>
                </div>
            </div>

            <div class="card-body">
                <h4 class="text-center mb-4 fw-bold text-dark">Welcome back! ✨</h4>
                <form id="loginForm">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Username</label>
                        <input type="text" class="form-control form-control-lg" autofocus id="usernameField" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Password</label>

                        <div class="input-group">
                            <input type="password" id="passwordField" class="form-control form-control-lg" required>

                            <span class="input-group-text" id="togglePassword" style="cursor:pointer;">
                                <i class="bi bi-eye-slash" id="toggleIcon"></i>
                            </span>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-login btn-lg w-100 text-white">
                        Login to Dashboard
                    </button>
                </form>

                <div class="text-center mt-4">
                    <small class="text-muted">
                        Don't have access? <a href="#" class="text-decoration-none fw-bold" style="color:#667eea">Contact Admin</a>
                    </small>
                </div>
            </div>
        </div>
    </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>

        document.getElementById('loginForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const username = document.getElementById('usernameField').value.trim();
            const password = document.getElementById('passwordField').value.trim();
           // alert(username +" "+ password);
            
            let resp; 

            try {
                resp = await fetch("login.php", {
                    method: "POST",
                    headers: {"Content-Type": "application/json"},
                    body: JSON.stringify({ username, password })
                });

                //console.log("Fetch OK:", resp);
            }
            catch(err) {
                console.error("Fetch failed:", err);
                return; // stop here
            }

            const data = await resp.json();
            //console.log("Parsed JSON:", data);

            if (data.status === "success") {
                if(username == "admin1")
                {
                    window.location.href = "admin-dashboard-xyz"; 
                }
                else{
                    window.location.href = "dashboard"; 
                }
            } else {
                alert(data.message);
            }
        });


    </script>



<script>
// Show / Hide Password Toggle
document.getElementById("togglePassword").addEventListener("click", () => {
    const input = document.getElementById("passwordField");
    const icon  = document.getElementById("toggleIcon");

    if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("bi-eye-slash");
        icon.classList.add("bi-eye");
    } else {
        input.type = "password";
        icon.classList.remove("bi-eye");
        icon.classList.add("bi-eye-slash");
    }
});
</script>

</body>
</html>