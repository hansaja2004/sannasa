<?php
session_start();
require 'db.php';

// Define a list of security questions
$security_questions = [
    "What is your mother's maiden name?",
    "What was your first pet's name?",
    "What is your favorite book?",
    "What was the make and model of your first car?",
    "In what city were you born?",
    "What is your favorite movie?",
    "What is the name of your childhood best friend?",
    "What was your high school mascot?",
    "What is your favorite food?",
    "What street did you grow up on?"
];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $terms    = isset($_POST['terms']);
    
    // Retrieve security questions from the selected options
    $sq1 = $_POST['security_q1']; 
    $sa1 = trim($_POST['security_a1']);
    $sq2 = $_POST['security_q2'];
    $sa2 = trim($_POST['security_a2']);
    $sq3 = $_POST['security_q3'];
    $sa3 = trim($_POST['security_a3']);

    // Server-side validation
    $errors = [];
    if (strlen($username) < 3) $errors[] = "Username must be at least 3 characters";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format";

    // Password policy
    $pw_policy = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*])[A-Za-z\d!@#$%^&*]{8,}$/';
    if (!preg_match($pw_policy, $password)) {
        $errors[] = "Password must be at least 8 characters, contain 1 uppercase, 1 lowercase, 1 number, and 1 symbol (!@#$%^&*)";
    }

    // Terms checkbox
    if (!$terms) $errors[] = "You must accept the Privacy Policy and Terms of Service";

    // Security questions validation: Check if selected question and answer are not empty
    if (empty($sq1) || empty($sa1) || empty($sq2) || empty($sa2) || empty($sq3) || empty($sa3)) {
        $errors[] = "All security questions and answers are required";
    }

    // Check if email is already registered (MySQLi)
    $stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) $errors[] = "This email is already registered";
    $stmt->close();

    if (empty($errors)) {
        $password_hash = password_hash($password, PASSWORD_BCRYPT);
        // Hash security answers as lowercase for case-insensitive comparison during verification
        $sa1_hash = password_hash(strtolower($sa1), PASSWORD_BCRYPT);
        $sa2_hash = password_hash(strtolower($sa2), PASSWORD_BCRYPT);
        $sa3_hash = password_hash(strtolower($sa3), PASSWORD_BCRYPT);
        
        $stmt = $conn->prepare("INSERT INTO users (username, email, password, security_q1, security_a1, security_q2, security_a2, security_q3, security_a3) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('sssssssss', $username, $email, $password_hash, $sq1, $sa1_hash, $sq2, $sa2_hash, $sq3, $sa3_hash);
        if ($stmt->execute()) {
            header("Location: login.php");
            exit();
        } else {
            $error = "Registration failed: " . $stmt->error;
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
    <title>Register</title>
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
        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="password"],
        .form-group select { /* Added style for select */
            width: calc(100% - 22px);
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 1rem;
            color: #374151;
            box-sizing: border-box;
            transition: border-color 0.2s ease-in-out;
        }
        .form-group input:focus,
        .form-group select:focus { /* Added style for select focus */
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }
        .password-policy {
            color: #6b7280;
            font-size: 0.9rem;
            margin-top: 5px;
            margin-bottom: 15px;
            line-height: 1.5;
        }
        .checkbox-group {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }
        .checkbox-group input[type="checkbox"] {
            width: 20px;
            height: 20px;
            margin-right: 10px;
            accent-color: #6366f1;
            border: 1px solid #d1d5db;
            border-radius: 4px;
        }
        .checkbox-group label {
            color: #4b5563;
            font-size: 0.95rem;
        }
        .checkbox-group a {
            color: #6366f1;
            text-decoration: none;
            font-weight: 500;
        }
        .checkbox-group a:hover {
            text-decoration: underline;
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
        .login-link {
            text-align: center;
            margin-top: 20px;
            font-size: 0.95rem;
            color: #6b7280;
        }
        .login-link a {
            color: #6366f1;
            text-decoration: none;
            font-weight: 500;
        }
        .login-link a:hover {
            text-decoration: underline;
        }
        .info-message {
            color: #6366f1;
            font-size: 0.9rem;
            margin-top: 5px;
            min-height: 20px;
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
    </style>
</head>
<body>
    <div class="form-container"><div>
    <div class="logo-anim logo-container">
        <a class="navbar-brand" href="loading.php?redirect=index.php">
            <svg width="50" height="50" viewBox="1900 1000 1200 1000" xmlns="http://www.w3.org/2000/svg" fill="#00a699">
                <path d="M 2988.39 1076.11 c -12.68 5.21 -43.54 17.15 -56.09 22.09 c -11.24 5.16 -43.11 20.34 -54.61 25.52 c -1.27 0.68 -2.56 1.41 -3.83 2.1 c 5.58 -76.5 10.54 -153.05 14.95 -229.62 c -16.5 7.89 -42.29 20.21 -58.77 28.13 c -8.58 4.65 -32.42 20.29 -40.86 24.87 c -113.15 79.61 -198.53 195.19 -244.83 325.82 c -25.28 169.88 -23.19 351.25 -36.42 523.54 c -1.57 10.6 -2.47 21.46 -2.57 32.59 c -0.19 2.14 -0.31 4.33 -0.51 6.47 c 6.05 -16.74 10.94 -37.89 17.81 -54.71 c 18.38 -46.96 49.02 -85.51 86.75 -116.47 c -9.16 137.18 -14.23 274.93 -25.67 407.39 c -0.44 4.3 -0.8 8.62 -1.14 12.95 c -0.51 5.67 -0.98 11.38 -1.51 17.02 c 21.19 -74.65 45.98 -155.18 92.38 -219.07 c 76.48 -111.45 216.76 -172.47 349.89 -154.67 c 21.83 -218.89 41.5 -447.91 55.06 -667.32 l 1.13 -16.54 C 3049.31 1056.38 3018.38 1065.48 2988.39 1076.11 Z M 2510.62 1783.73 c 14.52 -124.14 38.04 -246.88 53.43 -369.51 c 4.67 -40.12 11 -99.31 11.64 -131 c 39.57 -154.49 136.23 -295.38 288.42 -353.48 c -10.23 72.57 -19.91 145.2 -28.64 217.95 c -90.86 54.78 -178.75 131.39 -197.99 239.34 c -11.72 78.93 -19.41 159.5 -25.34 240.48 C 2562.15 1668.63 2524.04 1721.2 2510.62 1783.73 Z M 2833.67 1163.13 c -2.71 22.87 -5.36 45.75 -7.87 68.65 c -12.01 101.7 -22.82 203.51 -31.21 305.57 c -50.44 12.76 -102.1 34.55 -147.57 64.5 c 5.43 -44.77 10.33 -89.73 13.98 -135.26 c 2.12 -25.62 3.46 -51.41 5.17 -77.39 c 7.51 -75.67 59.18 -143 117.6 -190.9 C 2798.79 1185.57 2815.95 1173.92 2833.67 1163.13 Z M 2998.65 1543.18 c -5.34 47.01 -9.85 94.11 -14.47 141.19 c -215.7 0.22 -364.67 158.56 -396.79 361.96 c 15.39 -137.77 37.23 -269.97 54.54 -403.46 c 57.25 -37.3 125.34 -60.5 190.66 -71.44 c 16.53 -143.2 29.55 -286.76 40.19 -430.51 c 3.54 -1.91 7.15 -3.92 10.64 -5.76 c 11.52 -5.18 43.19 -18.95 54.29 -23.72 c 12.37 -4.27 43.09 -14.88 56.13 -19.06 c 20.09 -5.83 40.41 -10.87 60.66 -16.06 C 3033.94 1226.94 3015.12 1392.26 2998.65 1543.18 Z" />
                <path transform="scale(-1,1) translate(-4988,0)" d="M 2988.39 1076.11 c -12.68 5.21 -43.54 17.15 -56.09 22.09 c -11.24 5.16 -43.11 20.34 -54.61 25.52 c -1.27 0.68 -2.56 1.41 -3.83 2.1 c 5.58 -76.5 10.54 -153.05 14.95 -229.62 c -16.5 7.89 -42.29 20.21 -58.77 28.13 c -8.58 4.65 -32.42 20.29 -40.86 24.87 c -113.15 79.61 -198.53 195.19 -244.83 325.82 c -25.28 169.88 -23.19 351.25 -36.42 523.54 c -1.57 10.6 -2.47 21.46 -2.57 32.59 c -0.19 2.14 -0.31 4.33 -0.51 6.47 c 6.05 -16.74 10.94 -37.89 17.81 -54.71 c 18.38 -46.96 49.02 -85.51 86.75 -116.47 c -9.16 137.18 -14.23 274.93 -25.67 407.39 c -0.44 4.3 -0.8 8.62 -1.14 12.95 c -0.51 5.67 -0.98 11.38 -1.51 17.02 c 21.19 -74.65 45.98 -155.18 92.38 -219.07 c 76.48 -111.45 216.76 -172.47 349.89 -154.67 c 21.83 -218.89 41.5 -447.91 55.06 -667.32 l 1.13 -16.54 C 3049.31 1056.38 3018.38 1065.48 2988.39 1076.11 Z M 2510.62 1783.73 c 14.52 -124.14 38.04 -246.88 53.43 -369.51 c 4.67 -40.12 11 -99.31 11.64 -131 c 39.57 -154.49 136.23 -295.38 288.42 -353.48 c -10.23 72.57 -19.91 145.2 -28.64 217.95 c -90.86 54.78 -178.75 131.39 -197.99 239.34 c -11.72 78.93 -19.41 159.5 -25.34 240.48 C 2562.15 1668.63 2524.04 1721.2 2510.62 1783.73 Z M 2833.67 1163.13 c -2.71 22.87 -5.36 45.75 -7.87 68.65 c -12.01 101.7 -22.82 203.51 -31.21 305.57 c -50.44 12.76 -102.1 34.55 -147.57 64.5 c 5.43 -44.77 10.33 -89.73 13.98 -135.26 c 2.12 -25.62 3.46 -51.41 5.17 -77.39 c 7.51 -75.67 59.18 -143 117.6 -190.9 C 2798.79 1185.57 2815.95 1173.92 2833.67 1163.13 Z M 2998.65 1543.18 c -5.34 47.01 -9.85 94.11 -14.47 141.19 c -215.7 0.22 -364.67 158.56 -396.79 361.96 c 15.39 -137.77 37.23 -269.97 54.54 -403.46 c 57.25 -37.3 125.34 -60.5 190.66 -71.44 c 16.53 -143.2 29.55 -286.76 40.19 -430.51 c 3.54 -1.91 7.15 -3.92 10.64 -5.76 c 11.52 -5.18 43.19 -18.95 54.29 -23.72 c 12.37 -4.27 43.09 -14.88 56.13 -19.06 c 20.09 -5.83 40.41 -10.87 60.66 -16.06 C 3033.94 1226.94 3015.12 1392.26 2998.65 1543.18 Z" />
            </svg>
            <h1 style="color :#00a699;font-family: Futura, sans-serif;    margin-block-start: 0em;
    margin-block-end: 0em; margin-left: 10px;">Sannasa</h1>
        </a>
    </div>
    <h1 style="margin-block-start: 0em;">Create Account</h1></div>
        <?php if(!empty($error)) echo "<div class='error-message'>$error</div>"; ?>
        <form method="post" autocomplete="off" id="registerForm">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required placeholder="Enter your username"
                        value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required placeholder="Enter your email address"
                        value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                <div id="email-info" class="info-message"></div>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required placeholder="Enter your password">
                <div class="password-policy">
                    Must contain at least: 1 uppercase, 1 lowercase, 1 number, and 1 symbol (!@#$%^&*). Minimum 8 characters.
                </div>
            </div>
            <div class="form-group">
                <label for="security_q1">Security Question 1</label>
                <select name="security_q1" id="security_q1" class="form-control" required>
                    <option value="">Select a question</option>
                    <?php foreach ($security_questions as $q): ?>
                        <option value="<?= htmlspecialchars($q) ?>" <?= (isset($_POST['security_q1']) && $_POST['security_q1'] == $q) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($q) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <input type="text" name="security_a1" class="form-control mt-2" required placeholder="Answer" value="<?= htmlspecialchars($_POST['security_a1'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="security_q2">Security Question 2</label>
                <select name="security_q2" id="security_q2" class="form-control" required>
                    <option value="">Select a question</option>
                    <?php foreach ($security_questions as $q): ?>
                        <option value="<?= htmlspecialchars($q) ?>" <?= (isset($_POST['security_q2']) && $_POST['security_q2'] == $q) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($q) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <input type="text" name="security_a2" class="form-control mt-2" required placeholder="Answer" value="<?= htmlspecialchars($_POST['security_a2'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="security_q3">Security Question 3</label>
                <select name="security_q3" id="security_q3" class="form-control" required>
                    <option value="">Select a question</option>
                    <?php foreach ($security_questions as $q): ?>
                        <option value="<?= htmlspecialchars($q) ?>" <?= (isset($_POST['security_q3']) && $_POST['security_q3'] == $q) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($q) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <input type="text" name="security_a3" class="form-control mt-2" required placeholder="Answer" value="<?= htmlspecialchars($_POST['security_a3'] ?? '') ?>">
            </div>
            <div class="checkbox-group">
                <input type="checkbox" name="terms" id="terms" <?= isset($_POST['terms']) ? 'checked' : '' ?> required>
                <label for="terms">I agree to the <a href="privacy.html" target="_blank">Privacy Policy</a> and <a href="terms.html" target="_blank">Terms of Service</a></label>
            </div>
            <button type="submit">Register</button>
        </form>
        <div class="login-link">
            Already have an account? <a href="login.php">Log in</a><br>
        </div>
    </div>

    <script>
        function validPassword(pw) {
            return /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*])[A-Za-z\d!@#$%^&*]{8,}$/.test(pw);
        }

        document.getElementById('registerForm').onsubmit = function(e) {
            const username = this.username.value.trim();
            const email = this.email.value.trim();
            const password = this.password.value;
            const terms = this.terms.checked;
            let errors = [];

            if (username.length < 3) errors.push("Username must be at least 3 characters");
            if (!/^[\w\-\.]+@[\w\-]+\.[a-z]{2,}$/i.test(email)) errors.push("Invalid email format");
            if (!validPassword(password)) errors.push("Password must be at least 8 characters, contain 1 uppercase, 1 lowercase, 1 number, and 1 symbol (!@#$%^&*)");
            if (!terms) errors.push("You must accept the Privacy Policy and Terms of Service");
            if (window.emailTaken) errors.push("This email is already registered");

            // Security questions validation
            const sq1 = this.security_q1.value; // Value from select
            const sa1 = this.security_a1.value.trim();
            const sq2 = this.security_q2.value; // Value from select
            const sa2 = this.security_a2.value.trim();
            const sq3 = this.security_q3.value; // Value from select
            const sa3 = this.security_a3.value.trim();
            
            // Check if a question is selected and answer is provided
            if (!sq1 || !sa1 || !sq2 || !sa2 || !sq3 || !sa3) {
                errors.push("All security questions and answers are required");
            }

            // Check for duplicate security questions
            const selectedQuestions = [sq1, sq2, sq3];
            const uniqueQuestions = new Set(selectedQuestions);
            if (uniqueQuestions.size < selectedQuestions.length) {
                errors.push("Please select unique security questions.");
            }

            if (errors.length > 0) {
                alert(errors.join("\n"));
                e.preventDefault();
            }
        };

        document.getElementById('email').addEventListener('blur', function() {
            var email = this.value.trim();
            var info = document.getElementById('email-info');
            if (!email) { info.textContent = ""; return; }
            if (!/^[\w\-\.]+@[\w\-]+\.[a-z]{2,}$/i.test(email)) {
                info.textContent = "Invalid email format";
                info.style.color = "#ef4444";
                window.emailTaken = false;
                return;
            }
            var xhr = new XMLHttpRequest();
            xhr.open('POST', 'email_check.php', true);
            xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
            xhr.onreadystatechange = function() {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    if (xhr.responseText == "taken") {
                        info.textContent = "This email is already registered";
                        info.style.color = "#ef4444";
                        window.emailTaken = true;
                    } else {
                        info.textContent = "Email is available";
                        info.style.color = "#16a34a";
                        window.emailTaken = false;
                    }
                }
            };
            xhr.send('email=' + encodeURIComponent(email));
        });
    </script>
</body>
</html>