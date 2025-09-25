<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require __DIR__ . '/config.php';
    
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $user_type = trim($_POST['user_type'] ?? 'volunteer');
    
    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields.';
    } else {
		if ($user_type === 'organization') {
			// Organization login
			$hasId = false;
			if ($res = $conn->query("SHOW COLUMNS FROM organizations LIKE 'id'")) {
				$hasId = $res->num_rows > 0;
				$res->close();
			}
			$sql = $hasId
				? "SELECT id, org_name, email, contact_name FROM organizations WHERE email = ?"
				: "SELECT org_name, email, contact_name FROM organizations WHERE email = ?";
			$stmt = $conn->prepare($sql);
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $result = $stmt->get_result();
            
			if ($org = $result->fetch_assoc()) {
				$_SESSION['org_id'] = $hasId && isset($org['id']) ? (int)$org['id'] : 0;
                $_SESSION['org_name'] = $org['org_name'];
                $_SESSION['org_email'] = $org['email'];
                $_SESSION['contact_name'] = $org['contact_name'];
                
                header('Location: admin_org.php');
                exit;
            } else {
                $error = 'Invalid email or password.';
            }
        } else {
            // Volunteer login
            $sql = "SELECT id, full_name, email, phone, skills, availability FROM volunteers WHERE email = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($volunteer = $result->fetch_assoc()) {
                $_SESSION['volunteer_id'] = $volunteer['id'];
                $_SESSION['volunteer_name'] = $volunteer['full_name'];
                $_SESSION['volunteer_email'] = $volunteer['email'];
                $_SESSION['volunteer_phone'] = $volunteer['phone'];
                $_SESSION['volunteer_skills'] = $volunteer['skills'];
                $_SESSION['volunteer_availability'] = $volunteer['availability'];
                
                header('Location: admin_volunteer.php');
                exit;
            } else {
                $error = 'Invalid email or password.';
            }
        }
        $stmt->close();
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | NobleServe</title>
    <link rel="icon" type="image/x-icon" href="https:/static.photos/minimal/200x200/89">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://unpkg.com/feather-icons"></script>
    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
    <style>
        .royal-gradient {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
        }
        .gold-text {
            background: linear-gradient(to right, #f1c40f, #f39c12, #e67e22);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .card-glass {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.18);
        }
    </style>
</head>
<body class="royal-gradient text-white min-h-screen flex items-center justify-center">
    <div class="container mx-auto px-6 py-12">
        <div class="max-w-md mx-auto" data-aos="fade-up">
            <div class="card-glass p-8 rounded-xl shadow-lg">
                <div class="text-center mb-8">
                    <h1 class="text-3xl font-bold gold-text mb-2">Welcome Back</h1>
                    <p class="text-gray-400">Login to your NobleServe account</p>
                </div>
                
                <form action="login.php" method="POST" class="space-y-6">
                    <?php if (isset($error)): ?>
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                            <?= htmlspecialchars($error) ?>
                        </div>
                    <?php endif; ?>
                    
                    <!-- User Type Selection -->
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Login as:</label>
                        <div class="grid grid-cols-2 gap-2">
                            <label class="flex items-center p-3 bg-black bg-opacity-30 border border-gray-700 rounded-lg cursor-pointer hover:bg-opacity-50 transition">
                                <input type="radio" name="user_type" value="volunteer" checked class="text-yellow-600 focus:ring-yellow-500">
                                <span class="ml-2 text-sm">Volunteer</span>
                            </label>
                            <label class="flex items-center p-3 bg-black bg-opacity-30 border border-gray-700 rounded-lg cursor-pointer hover:bg-opacity-50 transition">
                                <input type="radio" name="user_type" value="organization" class="text-yellow-600 focus:ring-yellow-500">
                                <span class="ml-2 text-sm">Organization</span>
                            </label>
                        </div>
                    </div>
                    
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-300 mb-1">Email Address</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i data-feather="mail" class="text-gray-500"></i>
                            </div>
                            <input type="email" id="email" name="email" required class="w-full bg-black bg-opacity-30 border border-gray-700 rounded-lg py-3 pl-10 pr-4 text-white focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent" placeholder="your@email.com">
                        </div>
                    </div>
                    
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-300 mb-1">Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i data-feather="lock" class="text-gray-500"></i>
                            </div>
                            <input type="password" id="password" name="password" required class="w-full bg-black bg-opacity-30 border border-gray-700 rounded-lg py-3 pl-10 pr-4 text-white focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent" placeholder="••••••••">
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input id="remember-me" name="remember-me" type="checkbox" class="h-4 w-4 text-yellow-600 focus:ring-yellow-500 border-gray-700 rounded bg-black bg-opacity-30">
                            <label for="remember-me" class="ml-2 block text-sm text-gray-300">Remember me</label>
                        </div>
                        <div class="text-sm">
                            <a href="forgot_password.html" class="text-yellow-400 hover:text-yellow-300">Forgot password?</a>
                        </div>
                    </div>
                    
                    <div>
                        <button type="submit" class="w-full bg-yellow-600 hover:bg-yellow-700 text-white py-3 px-4 rounded-lg font-semibold transition focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 focus:ring-offset-gray-900">
                            Sign In
                        </button>
                    </div>
                </form>
                
                <div class="mt-6">
                    <div class="relative">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-gray-700"></div>
                        </div>
                        <div class="relative flex justify-center text-sm">
                            <span class="px-2 bg-gray-900 text-gray-400">Or continue with</span>
                        </div>
                    </div>
                    
                    <div class="mt-6 grid grid-cols-2 gap-3">
                        <a href="#" class="w-full inline-flex justify-center py-2 px-4 border border-gray-700 rounded-lg shadow-sm bg-black bg-opacity-30 text-sm font-medium text-white hover:bg-opacity-50 transition">
                            <i data-feather="github" class="h-5 w-5"></i>
                        </a>
                        <a href="#" class="w-full inline-flex justify-center py-2 px-4 border border-gray-700 rounded-lg shadow-sm bg-black bg-opacity-30 text-sm font-medium text-white hover:bg-opacity-50 transition">
                            <i data-feather="google" class="h-5 w-5"></i>
                        </a>
                    </div>
                </div>
                
                <div class="mt-8 text-center">
                    <p class="text-gray-400">
                        Don't have an account?
                        <a href="register_volunteer.html" class="text-yellow-400 hover:text-yellow-300 font-medium">Sign up as volunteer</a>
                        or
                        <a href="register_org.html" class="text-yellow-400 hover:text-yellow-300 font-medium">Register organization</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });
    </script>
    <script>
        feather.replace();
    </script>
</body>
</html>
