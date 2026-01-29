<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - FoodShare</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;800&display=swap" rel="stylesheet">
</head>
<body>
    <nav class="container navbar animate-fade-in">
        <a href="index.php" class="logo">FoodShare.</a>
        <div class="nav-links">
            <a href="login.php">Login</a>
        </div>
    </nav>

    <div class="container auth-container animate-fade-in">
        <div class="card">
            <h2 style="text-align: center; margin-bottom: 2rem;">Create Account</h2>
            <form action="auth.php" method="POST" data-ajax="true">
                <input type="hidden" name="action" value="register">
                
                <div class="form-group">
                    <label for="name" class="form-label">Full Name</label>
                    <input type="text" id="name" name="name" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" id="email" name="email" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="role" class="form-label">I am a...</label>
                    <select id="role" name="role" class="form-control" required>
                        <option value="donor">Donor (Hotel/Restaurant)</option>
                        <option value="receiver">Receiver (NGO/Individual)</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="org_name" class="form-label">Organization Name (Optional)</label>
                    <input type="text" id="org_name" name="org_name" class="form-control" placeholder="e.g., Grand Hotel">
                </div>

                <div class="form-group">
                    <label for="phone" class="form-label">Phone Number (Optional)</label>
                    <input type="text" id="phone" name="phone" class="form-control">
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">Sign Up</button>
            </form>
        </div>
    </div>
    
    <script src="assets/js/script.js"></script>
</body>
</html>
