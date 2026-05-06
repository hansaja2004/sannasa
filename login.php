<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    // Server-side validation
    $errors = [];
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format";
    if (empty($password)) $errors[] = "Password cannot be empty";

    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id,username,password,is_admin FROM users WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && isset($user['password']) && password_verify($password, $user['password'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['is_admin'] = $user['is_admin'];
            header("Location: loading.php?redirect=index.php");
            exit();
        } else {
            $error = "Invalid email or password";
        }
        $stmt->close();
    } else {
        $error = implode("<br>", $errors);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body {
            background: #f4f6f8;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
            box-sizing: border-box;
        }
        .form-container {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
            width: 400px;
            max-width: 95%;
        }
        .form-container h1 {
            color: #374151;
            text-align: center;
            margin-bottom: 25px;
            font-size: 2.2rem;
            font-weight: 600;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            color: #4b5563;
            font-size: 1rem;
            margin-bottom: 8px;
            font-weight: 500;
        }
        .form-group input[type="email"],
        .form-group input[type="password"] {
            width: calc(100%);
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 1rem;
            color: #374151;
            box-sizing: border-box;
            transition: border-color 0.2s ease-in-out;
        }
        .form-group input:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }
        button[type="submit"] {
            background-color: #6366f1;
            color: #fff;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.2s ease-in-out;
            width: 100%;
            box-sizing: border-box;
        }
        button[type="submit"]:hover {
            background-color: #4f46e5;
        }
        .error-message {
            background-color: #fef2f2;
            color: #ef4444;
            border: 1px solid #fca5a5;
            border-radius: 6px;
            padding: 12px;
            margin-bottom: 20px;
            font-size: 0.95rem;
            text-align: center;
        }
        .register-link {
            text-align: center;
            margin-top: 20px;
            font-size: 0.95rem;
            color: #6b7280;
        }
        .register-link a {
            color: #6366f1;
            text-decoration: none;
            font-weight: 500;
        }
        .register-link a:hover {
            text-decoration: underline;
        }
        .logo-container {
            display: flex;
            align-items: center; /* Vertically align SVG and h1 */
        }
        .navbar-brand {
            display: flex; 
            align-items: center;
            text-decoration: none;
            color: white; 
        }
        h1 {
            font-family: Futura, sans-serif;
            margin-left: 10px; /* Add some space between the SVG and the text */
        }
        .logo-anim {
      opacity: 0;
      transform: translateY(40px) scale(0.95);
      animation: logoFadeIn 1.2s cubic-bezier(.4,2,.6,1) 0.2s forwards;
    }
    @keyframes logoFadeIn {
      to {
        opacity: 1;
        transform: translateY(0) scale(1);
      }
    }
    .logo-anim.logo-container {
        justify-content: center;
        margin-bottom: 10px;
        width: 100%;
    }
    </style>
</head>
<body>
    <div class="form-container ">
        
       <a class="navbar-brand" href="loading.php?redirect=index.php">
        <div class="logo-anim logo-container">
        <a class="navbar-brand" href="loading.php?redirect=index.php">
            <svg width="50" height="50" viewBox="1900 1000 1200 1000" xmlns="http://www.w3.org/2000/svg" fill="#00a699">
                <path d="M 2988.39 1076.11 c -12.68 5.21 -43.54 17.15 -56.09 22.09 c -11.24 5.16 -43.11 20.34 -54.61 25.52 c -1.27 0.68 -2.56 1.41 -3.83 2.1 c 5.58 -76.5 10.54 -153.05 14.95 -229.62 c -16.5 7.89 -42.29 20.21 -58.77 28.13 c -8.58 4.65 -32.42 20.29 -40.86 24.87 c -113.15 79.61 -198.53 195.19 -244.83 325.82 c -25.28 169.88 -23.19 351.25 -36.42 523.54 c -1.57 10.6 -2.47 21.46 -2.57 32.59 c -0.19 2.14 -0.31 4.33 -0.51 6.47 c 6.05 -16.74 10.94 -37.89 17.81 -54.71 c 18.38 -46.96 49.02 -85.51 86.75 -116.47 c -9.16 137.18 -14.23 274.93 -25.67 407.39 c -0.44 4.3 -0.8 8.62 -1.14 12.95 c -0.51 5.67 -0.98 11.38 -1.51 17.02 c 21.19 -74.65 45.98 -155.18 92.38 -219.07 c 76.48 -111.45 216.76 -172.47 349.89 -154.67 c 21.83 -218.89 41.5 -447.91 55.06 -667.32 l 1.13 -16.54 C 3049.31 1056.38 3018.38 1065.48 2988.39 1076.11 Z M 2510.62 1783.73 c 14.52 -124.14 38.04 -246.88 53.43 -369.51 c 4.67 -40.12 11 -99.31 11.64 -131 c 39.57 -154.49 136.23 -295.38 288.42 -353.48 c -10.23 72.57 -19.91 145.2 -28.64 217.95 c -90.86 54.78 -178.75 131.39 -197.99 239.34 c -11.72 78.93 -19.41 159.5 -25.34 240.48 C 2562.15 1668.63 2524.04 1721.2 2510.62 1783.73 Z M 2833.67 1163.13 c -2.71 22.87 -5.36 45.75 -7.87 68.65 c -12.01 101.7 -22.82 203.51 -31.21 305.57 c -50.44 12.76 -102.1 34.55 -147.57 64.5 c 5.43 -44.77 10.33 -89.73 13.98 -135.26 c 2.12 -25.62 3.46 -51.41 5.17 -77.39 c 7.51 -75.67 59.18 -143 117.6 -190.9 C 2798.79 1185.57 2815.95 1173.92 2833.67 1163.13 Z M 2998.65 1543.18 c -5.34 47.01 -9.85 94.11 -14.47 141.19 c -215.7 0.22 -364.67 158.56 -396.79 361.96 c 15.39 -137.77 37.23 -269.97 54.54 -403.46 c 57.25 -37.3 125.34 -60.5 190.66 -71.44 c 16.53 -143.2 29.55 -286.76 40.19 -430.51 c 3.54 -1.91 7.15 -3.92 10.64 -5.76 c 11.52 -5.18 43.19 -18.95 54.29 -23.72 c 12.37 -4.27 43.09 -14.88 56.13 -19.06 c 20.09 -5.83 40.41 -10.87 60.66 -16.06 C 3033.94 1226.94 3015.12 1392.26 2998.65 1543.18 Z" />
                <path transform="scale(-1,1) translate(-4988,0)" d="M 2988.39 1076.11 c -12.68 5.21 -43.54 17.15 -56.09 22.09 c -11.24 5.16 -43.11 20.34 -54.61 25.52 c -1.27 0.68 -2.56 1.41 -3.83 2.1 c 5.58 -76.5 10.54 -153.05 14.95 -229.62 c -16.5 7.89 -42.29 20.21 -58.77 28.13 c -8.58 4.65 -32.42 20.29 -40.86 24.87 c -113.15 79.61 -198.53 195.19 -244.83 325.82 c -25.28 169.88 -23.19 351.25 -36.42 523.54 c -1.57 10.6 -2.47 21.46 -2.57 32.59 c -0.19 2.14 -0.31 4.33 -0.51 6.47 c 6.05 -16.74 10.94 -37.89 17.81 -54.71 c 18.38 -46.96 49.02 -85.51 86.75 -116.47 c -9.16 137.18 -14.23 274.93 -25.67 407.39 c -0.44 4.3 -0.8 8.62 -1.14 12.95 c -0.51 5.67 -0.98 11.38 -1.51 17.02 c 21.19 -74.65 45.98 -155.18 92.38 -219.07 c 76.48 -111.45 216.76 -172.47 349.89 -154.67 c 21.83 -218.89 41.5 -447.91 55.06 -667.32 l 1.13 -16.54 C 3049.31 1056.38 3018.38 1065.48 2988.39 1076.11 Z M 2510.62 1783.73 c 14.52 -124.14 38.04 -246.88 53.43 -369.51 c 4.67 -40.12 11 -99.31 11.64 -131 c 39.57 -154.49 136.23 -295.38 288.42 -353.48 c -10.23 72.57 -19.91 145.2 -28.64 217.95 c -90.86 54.78 -178.75 131.39 -197.99 239.34 c -11.72 78.93 -19.41 159.5 -25.34 240.48 C 2562.15 1668.63 2524.04 1721.2 2510.62 1783.73 Z M 2833.67 1163.13 c -2.71 22.87 -5.36 45.75 -7.87 68.65 c -12.01 101.7 -22.82 203.51 -31.21 305.57 c -50.44 12.76 -102.1 34.55 -147.57 64.5 c 5.43 -44.77 10.33 -89.73 13.98 -135.26 c 2.12 -25.62 3.46 -51.41 5.17 -77.39 c 7.51 -75.67 59.18 -143 117.6 -190.9 C 2798.79 1185.57 2815.95 1173.92 2833.67 1163.13 Z M 2998.65 1543.18 c -5.34 47.01 -9.85 94.11 -14.47 141.19 c -215.7 0.22 -364.67 158.56 -396.79 361.96 c 15.39 -137.77 37.23 -269.97 54.54 -403.46 c 57.25 -37.3 125.34 -60.5 190.66 -71.44 c 16.53 -143.2 29.55 -286.76 40.19 -430.51 c 3.54 -1.91 7.15 -3.92 10.64 -5.76 c 11.52 -5.18 43.19 -18.95 54.29 -23.72 c 12.37 -4.27 43.09 -14.88 56.13 -19.06 c 20.09 -5.83 40.41 -10.87 60.66 -16.06 C 3033.94 1226.94 3015.12 1392.26 2998.65 1543.18 Z" />
            </svg>
            <h1 style="color :#00a699;font-family: Futura, sans-serif; margin-left: 10px;">Sannasa</h1>
        </a>
    </div></a> <h1 style="margin-block-start: 0em;">Log In</h1>
        <?php if(!empty($error)) echo "<div class='error-message'>$error</div>"; ?>
        <form method="post" autocomplete="off" id="loginForm">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required placeholder="Enter your email address"
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required placeholder="Enter your password">
            </div>
            <button type="submit">Log In</button>
        </form>
        <div class="register-link">
            Don't have an account? <a href="register.php">Register here</a><br>
            <a href="forgot_password.php">Forgot password?</a>
        </div>
    </div>

    <script>
        document.getElementById('loginForm').onsubmit = function(e) {
            const email = this.email.value.trim();
            const password = this.password.value;
            let errors = [];

            if (!/^[\w\-\.]+@[\w\-]+\.[a-z]{2,}$/i.test(email)) errors.push("Invalid email format");
            if (!password) errors.push("Password cannot be empty");

            if (errors.length > 0) {
                alert(errors.join("\n"));
                e.preventDefault();
            }
        };
    </script>
</body>
</html>