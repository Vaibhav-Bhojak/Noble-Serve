<?php
session_start();

require __DIR__ . '/config.php';

if (!isset($_SESSION['org_id'])) {
    header('Location: org_login.php');
    exit;
}

$orgEmail = isset($_SESSION['org_email']) ? (string)$_SESSION['org_email'] : '';

// Refresh org info from DB in case it changed
$org = null;
if ($orgEmail !== '') {
    $stmt = $conn->prepare('SELECT org_name, email, contact_name FROM organizations WHERE email = ? LIMIT 1');
    if ($stmt) {
        $stmt->bind_param('s', $orgEmail);
        if ($stmt->execute()) {
            $result = $stmt->get_result();
            $org = $result->fetch_assoc();
        }
        $stmt->close();
    }
}

if ($org) {
    $_SESSION['org_name'] = $org['org_name'];
    $_SESSION['org_email'] = $org['email'];
    $_SESSION['contact_name'] = $org['contact_name'];
}

$orgName = htmlspecialchars($_SESSION['org_name'] ?? 'Organization');
$contactName = htmlspecialchars($_SESSION['contact_name'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Organization Dashboard | NobleServe</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        .sidebar {
            width: 280px;
            transition: all 0.3s;
        }
        .sidebar-collapsed {
            width: 80px;
        }
        .main-content {
            margin-left: 280px;
            transition: all 0.3s;
        }
        .main-content-collapsed {
            margin-left: 80px;
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (!<?php echo isset($_SESSION['org_id']) ? 'true' : 'false'; ?>) {
                window.location.href = 'org_login.php';
            }
        });
    </script>
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
    <meta http-equiv="Pragma" content="no-cache" />
    <meta http-equiv="Expires" content="0" />
    <link rel="preconnect" href="https://cdn.tailwindcss.com">
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link rel="preconnect" href="https://unpkg.com">
    <meta name="robots" content="noindex">
    <meta name="referrer" content="no-referrer">
    <meta name="format-detection" content="telephone=no">
    <meta name="color-scheme" content="dark">
    <meta name="theme-color" content="#1a1a2e">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="NobleServe">
    <meta name="application-name" content="NobleServe">
    <meta name="msapplication-TileColor" content="#1a1a2e">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="Organization dashboard">
</head>
<body class="royal-gradient text-white min-h-screen">
    <div class="flex">
        <!-- Sidebar -->
        <div class="sidebar fixed h-full bg-black bg-opacity-30 backdrop-filter backdrop-blur-lg z-10" id="sidebar">
            <div class="p-4 flex flex-col h-full">
                <div class="flex items-center justify-between mb-8">
                    <a href="index.html" class="text-xl font-bold gold-text">NobleServe</a>
                    <button id="sidebarToggle" class="text-gray-400 hover:text-white focus:outline-none">
                        <i data-feather="chevron-left"></i>
                    </button>
                </div>
                
                <div class="flex-1 flex flex-col">
                    <nav class="space-y-2">
                        <a href="#" class="flex items-center space-x-3 p-3 rounded-lg bg-yellow-600 bg-opacity-20 text-yellow-300">
                            <i data-feather="home"></i>
                            <span class="sidebar-text">Dashboard</span>
                        </a>
                        <a href="volunteer_list.html" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-white hover:bg-opacity-10 transition">
                            <i data-feather="users"></i>
                            <span class="sidebar-text">Volunteers</span>
                        </a>
                        <a href="projects.html" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-white hover:bg-opacity-10 transition">
                            <i data-feather="clipboard"></i>
                            <span class="sidebar-text">Projects</span>
                        </a>
                        <a href="#" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-white hover:bg-opacity-10 transition">
                            <i data-feather="bar-chart-2"></i>
                            <span class="sidebar-text">Analytics</span>
                        </a>
                        <a href="#" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-white hover:bg-opacity-10 transition">
                            <i data-feather="settings"></i>
                            <span class="sidebar-text">Settings</span>
                        </a>
                    </nav>
                    
                    <div class="mt-auto">
                        <div class="p-4 rounded-lg bg-black bg-opacity-20">
                            <div class="flex items-center space-x-3">
                                <img src="http://static.photos/education/200x200/1" alt="User" class="w-10 h-10 rounded-full border-2 border-yellow-500">
                                <div class="sidebar-text">
                                    <div class="font-medium"><?php echo $orgName; ?></div>
                                    <div class="text-xs text-gray-400">Organization</div>
                                </div>
                            </div>
                        </div>
                        <a href="org_logout.php" class="flex items-center space-x-3 p-3 mt-2 rounded-lg hover:bg-white hover:bg-opacity-10 transition">
                            <i data-feather="log-out"></i>
                            <span class="sidebar-text">Logout</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="main-content flex-1 p-8" id="mainContent">
            <div class="flex justify-between items-center mb-8">
                <h1 class="text-3xl font-bold gold-text">Welcome, <?php echo $orgName; ?><?php echo $contactName ? ' — ' . $contactName : ''; ?></h1>
                <button class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg flex items-center space-x-2">
                    <i data-feather="plus" class="w-4 h-4"></i>
                    <a href="new_project.html" style="text-decoration: none;"><span>New Project</span></a>
                </button>
            </div>
            
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="card-glass p-6 rounded-xl">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-400">Total Volunteers</p>
                            <h3 class="text-3xl font-bold">124</h3>
                        </div>
                        <div class="p-3 rounded-full bg-yellow-600 bg-opacity-20 text-yellow-400">
                            <i data-feather="users"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="flex items-center text-green-400 text-sm">
                            <i data-feather="trending-up" class="w-4 h-4 mr-1"></i>
                            <span>12% from last month</span>
                        </div>
                    </div>
                </div>
                
                <div class="card-glass p-6 rounded-xl">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-400">Active Projects</p>
                            <h3 class="text-3xl font-bold">7</h3>
                        </div>
                        <div class="p-3 rounded-full bg-blue-600 bg-opacity-20 text-blue-400">
                            <i data-feather="clipboard"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="flex items-center text-green-400 text-sm">
                            <i data-feather="trending-up" class="w-4 h-4 mr-1"></i>
                            <span>2 new this month</span>
                        </div>
                    </div>
                </div>
                
                <div class="card-glass p-6 rounded-xl">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-400">Pending Applications</p>
                            <h3 class="text-3xl font-bold">23</h3>
                        </div>
                        <div class="p-3 rounded-full bg-purple-600 bg-opacity-20 text-purple-400">
                            <i data-feather="file-text"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="flex items-center text-yellow-400 text-sm">
                            <i data-feather="alert-circle" class="w-4 h-4 mr-1"></i>
                            <span>Need review</span>
                        </div>
                    </div>
                </div>
                
                <div class="card-glass p-6 rounded-xl">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-400">Impact Score</p>
                            <h3 class="text-3xl font-bold">89.5</h3>
                        </div>
                        <div class="p-3 rounded-full bg-green-600 bg-opacity-20 text-green-400">
                            <i data-feather="award"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="flex items-center text-green-400 text-sm">
                            <i data-feather="trending-up" class="w-4 h-4 mr-1"></i>
                            <span>Top 15% in category</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Charts Row -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <div class="card-glass p-6 rounded-xl">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-xl font-bold">Volunteer Growth</h3>
                        <div class="flex space-x-2">
                            <button class="text-xs px-2 py-1 rounded bg-black bg-opacity-30">Monthly</button>
                            <button class="text-xs px-2 py-1 rounded hover:bg-black hover:bg-opacity-30">Yearly</button>
                        </div>
                    </div>
                    <canvas id="volunteerChart" height="250"></canvas>
                </div>
                
                <div class="card-glass p-6 rounded-xl">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-xl font-bold">Project Status</h3>
                        <div class="text-sm text-gray-400">Last updated today</div>
                    </div>
                    <canvas id="projectChart" height="250"></canvas>
                </div>
            </div>
            
            <!-- Recent Volunteers -->
            <div class="card-glass rounded-xl overflow-hidden mb-8">
                <div class="p-6 border-b border-gray-800">
                    <h3 class="text-xl font-bold">Recent Volunteer Applications</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-800">
                        <thead class="bg-black bg-opacity-20">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Name</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Applied For</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Date</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Status</th>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-400 uppercase tracking-wider">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800">
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <img class="h-10 w-10 rounded-full" src="http://static.photos/people/200x200/1" alt="">
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium">Sarah Johnson</div>
                                            <div class="text-sm text-gray-400">sarah@example.com</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm">Teaching Assistant</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">
                                    2 days ago
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-600 bg-opacity-20 text-yellow-300">
                                        Pending
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <a href="#" class="text-yellow-400 hover:text-yellow-300 mr-3">View</a>
                                    <a href="#" class="text-green-400 hover:text-green-300">Approve</a>
                                </td>
                            </tr>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <img class="h-10 w-10 rounded-full" src="http://static.photos/people/200x200/2" alt="">
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium">Michael Chen</div>
                                            <div class="text-sm text-gray-400">michael@example.com</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm">Fundraising Coordinator</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">
                                    3 days ago
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-600 bg-opacity-20 text-green-300">
                                        Approved
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <a href="#" class="text-yellow-400 hover:text-yellow-300 mr-3">View</a>
                                    <a href="#" class="text-red-400 hover:text-red-300">Reject</a>
                                </td>
                            </tr>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <img class="h-10 w-10 rounded-full" src="http://static.photos/people/200x200/3" alt="">
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium">David Wilson</div>
                                            <div class="text-sm text-gray-400">david@example.com</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm">Event Volunteer</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">
                                    1 week ago
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-600 bg-opacity-20 text-blue-300">
                                        Interview
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <a href="#" class="text-yellow-400 hover:text-yellow-300 mr-3">View</a>
                                    <a href="#" class="text-green-400 hover:text-green-300">Schedule</a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="p-4 border-t border-gray-800 text-center">
                    <a href="#" class="text-yellow-400 hover:text-yellow-300 font-medium">View all applications</a>
                </div>
            </div>
            
            <!-- Current Projects -->
            <div class="card-glass rounded-xl overflow-hidden">
                <div class="p-6 border-b border-gray-800">
                    <h3 class="text-xl font-bold">Current Projects</h3>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 p-6">
                    <div class="bg-black bg-opacity-20 rounded-xl overflow-hidden border border-gray-800 hover:border-yellow-500 transition">
                        <img src="http://static.photos/education/640x360/1" alt="Project" class="w-full h-40 object-cover">
                        <div class="p-4">
                            <h4 class="font-bold mb-2">After School Program</h4>
                            <p class="text-sm text-gray-400 mb-4">Providing educational support to underprivileged children after school hours.</p>
                            <div class="flex justify-between items-center">
                                <div class="flex items-center text-sm text-yellow-400">
                                    <i data-feather="users" class="w-4 h-4 mr-1"></i>
                                    <span>12/20 volunteers</span>
                                </div>
                                <a href="#" class="text-sm text-yellow-400 hover:text-yellow-300">Manage</a>
                            </div>
                        </div>
                    </div>
                    <div class="bg-black bg-opacity-20 rounded-xl overflow-hidden border border-gray-800 hover:border-yellow-500 transition">
                        <img src="http://static.photos/education/640x360/2" alt="Project" class="w-full h-40 object-cover">
                        <div class="p-4">
                            <h4 class="font-bold mb-2">Summer Camp Initiative</h4>
                            <p class="text-sm text-gray-400 mb-4">Annual summer camp for children from low-income families.</p>
                            <div class="flex justify-between items-center">
                                <div class="flex items-center text-sm text-yellow-400">
                                    <i data-feather="users" class="w-4 h-4 mr-1"></i>
                                    <span>8/15 volunteers</span>
                                </div>
                                <a href="#" class="text-sm text-yellow-400 hover:text-yellow-300">Manage</a>
                            </div>
                        </div>
                    </div>
                    <div class="bg-black bg-opacity-20 rounded-xl overflow-hidden border border-gray-800 hover:border-yellow-500 transition">
                        <img src="http://static.photos/education/640x360/3" alt="Project" class="w-full h-40 object-cover">
                        <div class="p-4">
                            <h4 class="font-bold mb-2">Digital Literacy Drive</h4>
                            <p class="text-sm text-gray-400 mb-4">Teaching basic computer skills to adults in rural communities.</p>
                            <div class="flex justify-between items-center">
                                <div class="flex items-center text-sm text-yellow-400">
                                    <i data-feather="users" class="w-4 h-4 mr-1"></i>
                                    <span>5/10 volunteers</span>
                                </div>
                                <a href="#" class="text-sm text-yellow-400 hover:text-yellow-300">Manage</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Sidebar toggle
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('mainContent');
        const sidebarToggle = document.getElementById('sidebarToggle');
        
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('sidebar-collapsed');
            mainContent.classList.toggle('main-content-collapsed');
            
            if (sidebar.classList.contains('sidebar-collapsed')) {
                sidebarToggle.innerHTML = '<i data-feather="chevron-right"></i>';
            } else {
                sidebarToggle.innerHTML = '<i data-feather="chevron-left"></i>';
            }
            feather.replace();
        });
        
        // Charts
        const volunteerCtx = document.getElementById('volunteerChart').getContext('2d');
        const volunteerChart = new Chart(volunteerCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
                datasets: [{
                    label: 'New Volunteers',
                    data: [12, 19, 15, 27, 22, 18, 24],
                    backgroundColor: 'rgba(241, 196, 15, 0.1)',
                    borderColor: 'rgba(241, 196, 15, 1)',
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(255, 255, 255, 0.1)'
                        },
                        ticks: {
                            color: 'rgba(255, 255, 255, 0.7)'
                        }
                    },
                    x: {
                        grid: {
                            color: 'rgba(255, 255, 255, 0.1)'
                        },
                        ticks: {
                            color: 'rgba(255, 255, 255, 0.7)'
                        }
                    }
                }
            }
        });
        
        const projectCtx = document.getElementById('projectChart').getContext('2d');
        const projectChart = new Chart(projectCtx, {
            type: 'doughnut',
            data: {
                labels: ['Completed', 'In Progress', 'Planning', 'On Hold'],
                datasets: [{
                    data: [15, 7, 3, 2],
                    backgroundColor: [
                        'rgba(46, 204, 113, 0.8)',
                        'rgba(52, 152, 219, 0.8)',
                        'rgba(241, 196, 15, 0.8)',
                        'rgba(231, 76, 60, 0.8)'
                    ],
                    borderColor: [
                        'rgba(46, 204, 113, 1)',
                        'rgba(52, 152, 219, 1)',
                        'rgba(241, 196, 15, 1)',
                        'rgba(231, 76, 60, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: {
                            color: 'rgba(255, 255, 255, 0.7)'
                        }
                    }
                },
                cutout: '70%'
            }
        });
    </script>
    <script>
        feather.replace();
    </script>
</body>
</html>

