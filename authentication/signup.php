<?php
session_start();
require_once '../config/databasecafeteria.php';


$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = trim($_POST['password']);

    if ($username === '' || $email === '' || $password === '' || $phone === '') {
        $error = "All fields are required";
    } else {
        $check = $pdo->prepare("SELECT user_id FROM users WHERE email = ?");
        $check->execute([$email]);

        if ($check->rowCount() > 0) {
            $error = "Email already registered";
        } else {
            $stmt = $pdo->prepare(
                "INSERT INTO users (username, email, phone, password, role)
                 VALUES (?, ?, ?, ?, 'customer')"
            );
            $stmt->execute([$username, $email, $phone, $password]);

            $success = "Account created. You can login now.";
        }
    }
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">


    <link rel="stylesheet" href="../authentication/auth.css">
</head>


<body class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <!-- Header -->
            <div class="auth-header text-center mb-4">
                <h2 class="fw-bold">Create Account</h2>
                <p class="text-muted">Join our cafeteria community</p>
            </div>
            
            <!-- Error/Success Messages -->
            <?php if($error): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <?php echo $error; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    <?php echo $success; ?>
                    <p class="mt-2 mb-0">
                        <a href="login.php" class="alert-link">Click here to login</a>
                    </p>
                </div>
            <?php endif; ?>
            
            <!-- Signup Form (only show if not successful) -->
            <?php if(!$success): ?>
            <form method="POST" action="" class="auth-form" id="signupForm">
                <div class="row">
                    <div class="col-12 mb-3">
                        <label for="username" class="form-label fw-semibold">
                            <i class="fas fa-user me-1"></i>Username *
                        </label>
                        <input type="text" 
                               class="form-control" 
                               id="username" 
                               name="username" 
                               required
                               minlength="3"
                               placeholder="Choose username"
                               value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                    </div>
                    
                    <div class="col-12 mb-3">
                        <label for="email" class="form-label fw-semibold">
                            <i class="fas fa-envelope me-1"></i>Email *
                        </label>
                        <input type="email" 
                               class="form-control" 
                               id="email" 
                               name="email" 
                               required
                               placeholder="your@email.com"
                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="phone" class="form-label fw-semibold">
                        <i class="fas fa-phone me-1"></i>Phone Number
                    </label>
                    <input type="tel" 
                           class="form-control" 
                           id="phone" 
                           name="phone"
                           placeholder="01X-XXXX XXXX"
                           value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                </div>
                
                <div class="row">
                    <div class="password mb-3">
                        <label for="password" class="form-label fw-semibold">
                            <i class="fas fa-lock me-1"></i>Password *
                        </label>
                        <input type="password" 
                               class="form-control" 
                               id="password" 
                               name="password" 
                               required
                               placeholder="Enter password">

                    </div>
                
                <button type="submit" class="btn btn-primary btn-lg w-100 mb-3" id="submitBtn">
                    <i class="fas fa-user-plus me-2"></i>Create Account
                </button>
            </form>
            
            <!-- Login Link -->
            <div class="auth-footer text-center mt-3">
                <p class="mb-0">
                    Already have an account? 
                    <a href="login.php" class="fw-semibold text-decoration-none">Login here</a>
                </p>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script>
        
        // Form validation
        document.getElementById('signupForm').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
        });
        
        // Auto-format phone number
        document.getElementById('phone').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 3 && value.length <= 6) {
                value = value.replace(/(\d{3})(\d+)/, '$1-$2');
            } else if (value.length > 6) {
                value = value.replace(/(\d{3})(\d{3})(\d+)/, '$1-$2 $3');
            }
            e.target.value = value;
        });
    </script>
</body>
</html>

