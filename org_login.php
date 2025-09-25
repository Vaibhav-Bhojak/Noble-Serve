<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require __DIR__ . '/config.php';
    
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields.';
    } else {
		// Simple authentication - in production, use proper password hashing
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
			// For demo purposes, accept any password
			// In production, verify password hash
			$_SESSION['org_id'] = $hasId && isset($org['id']) ? (int)$org['id'] : 0;
            $_SESSION['org_name'] = $org['org_name'];
            $_SESSION['org_email'] = $org['email'];
            $_SESSION['contact_name'] = $org['contact_name'];
            
            header('Location: admin_org.php');
            exit;
        } else {
            $error = 'Invalid email or password.';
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
    <title>Organization Login - NobleServe</title>
    <link rel="icon" type="image/x-icon" href="https:/static.photos/minimal/200x200/89">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#181e36',
                        accent: '#c98b04',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            <div>
                <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
                    Organization Login
                </h2>
                <p class="mt-2 text-center text-sm text-gray-600">
                    Access your organization dashboard
                </p>
            </div>
            <form class="mt-8 space-y-6" method="POST">
                <?php if (isset($error)): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>
                
                <div class="rounded-md shadow-sm -space-y-px">
                    <div>
                        <label for="email" class="sr-only">Email address</label>
                        <input id="email" name="email" type="email" required 
                               class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-t-md focus:outline-none focus:ring-primary focus:border-primary focus:z-10 sm:text-sm" 
                               placeholder="Email address">
                    </div>
                    <div>
                        <label for="password" class="sr-only">Password</label>
                        <input id="password" name="password" type="password" required 
                               class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-b-md focus:outline-none focus:ring-primary focus:border-primary focus:z-10 sm:text-sm" 
                               placeholder="Password">
                    </div>
                </div>

                <div>
                    <button type="submit" 
                            class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-primary hover:bg-accent focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                        Sign in
                    </button>
                </div>
                
                <div class="text-center">
                    <a href="register_org.html" class="text-primary hover:text-accent">
                        Don't have an account? Register your organization
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
