<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - FoodShare</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;800&display=swap" rel="stylesheet">
</head>
<body>
    <nav class="container navbar animate-fade-in">
        <a href="index.php" class="logo">FoodShare.</a>
        <div class="nav-links">
            <a href="signup.php">Sign Up</a>
        </div>
    </nav>

    <div class="container auth-container animate-fade-in">
        <div class="card">
            <h2 style="text-align: center; margin-bottom: 2rem;">Welcome Back</h2>
            <form action="auth.php" method="POST" data-ajax="true">
                <input type="hidden" name="action" value="login">
                
                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" id="email" name="email" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">Sign In</button>
                
                <div style="text-align: center; margin-top: 20px;">
                    <a href="signup.php" style="text-decoration: none; color: var(--primary);">Don't have an account? Sign up</a>
                </div>
            </form>
        </div>
    </div>
    
    <script src="assets/js/script.js"></script>
</body>
</html>
