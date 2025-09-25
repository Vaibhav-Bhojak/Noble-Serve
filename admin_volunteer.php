<?php
session_start();

// Check if volunteer is logged in
if (!isset($_SESSION['volunteer_id'])) {
    header('Location: volunteer_login.php');
    exit;
}

require __DIR__ . '/config.php';

// Get volunteer data
$volunteer_id = $_SESSION['volunteer_id'];
$volunteer_name = $_SESSION['volunteer_name'];
$volunteer_email = $_SESSION['volunteer_email'];

// Get volunteer statistics (mock data for now - in real app, calculate from database)
$total_hours = rand(20, 150);
$total_projects = rand(3, 20);
$total_organizations = rand(1, 8);
$total_badges = rand(2, 10);

// Determine volunteer tier based on hours
if ($total_hours >= 100) {
    $tier = 'Gold';
    $tier_color = 'gold';
} elseif ($total_hours >= 50) {
    $tier = 'Silver';
    $tier_color = 'silver';
} else {
    $tier = 'Bronze';
    $tier_color = 'bronze';
}

// Get first name for welcome message
$first_name = explode(' ', $volunteer_name)[0];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Volunteer Dashboard | NobleServe</title>
    <link rel="icon" type="image/x-icon" href="https:/static.photos/minimal/200x200/89">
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
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .badge-gold {
            background: linear-gradient(to right, #f1c40f, #f39c12);
            color: #1a1a2e;
        }
        .badge-silver {
            background: linear-gradient(to right, #bdc3c7, #7f8c8d);
            color: #1a1a2e;
        }
        .badge-bronze {
            background: linear-gradient(to right, #cd7f32, #a67c52);
            color: #1a1a2e;
        }
    </style>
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
                        <a href="my_application.html" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-white hover:bg-opacity-10 transition">
                            <i data-feather="briefcase"></i>
                            <span class="sidebar-text">My Applications</span>
                        </a>
                        <a href="#" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-white hover:bg-opacity-10 transition">
                            <i data-feather="award"></i>
                            <span class="sidebar-text">Badges & Perks</span>
                        </a>
                        <a href="#" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-white hover:bg-opacity-10 transition">
                            <i data-feather="settings"></i>
                            <span class="sidebar-text">Settings</span>
                        </a>
                    </nav>
                    
                    <div class="mt-auto">
                        <div class="p-4 rounded-lg bg-black bg-opacity-20">
                            <div class="flex items-center space-x-3">
                                <img src="http://static.photos/people/200x200/<?= $volunteer_id % 10 + 1 ?>" alt="User" class="w-10 h-10 rounded-full border-2 border-yellow-500">
                                <div class="sidebar-text">
                                    <div class="font-medium"><?= htmlspecialchars($volunteer_name) ?></div>
                                    <div class="text-xs text-gray-400">Volunteer</div>
                                </div>
                            </div>
                        </div>
                        <a href="volunteer_logout.php" class="flex items-center space-x-3 p-3 mt-2 rounded-lg hover:bg-white hover:bg-opacity-10 transition">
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
                <h1 class="text-3xl font-bold gold-text">Volunteer Dashboard</h1>
                <button class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg flex items-center space-x-2">
                    <i data-feather="search" class="w-4 h-4"></i>
                    <a href="surff_projects.html" style="text-decoration: none;"><span>Find Opportunities</span></a>
                </button>
            </div>
            
            <!-- Welcome Card -->
            <div class="card-glass p-6 rounded-xl mb-8 bg-gradient-to-r from-yellow-600/10 to-yellow-800/10 border border-yellow-500/30">
                <div class="flex flex-col md:flex-row items-center">
                    <div class="md:flex-1 mb-4 md:mb-0">
                        <h2 class="text-2xl font-bold mb-2">Welcome back, <?= htmlspecialchars($first_name) ?>!</h2>
                        <p class="text-gray-300 mb-4">You've contributed <span class="text-yellow-400 font-bold"><?= $total_hours ?> hours</span> of service this year. Keep up the great work!</p>
                        <div class="flex space-x-4">
                            <div class="text-center">
                                <div class="text-3xl font-bold gold-text"><?= $total_projects ?></div>
                                <div class="text-sm text-gray-400">Projects</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-bold gold-text"><?= $total_organizations ?></div>
                                <div class="text-sm text-gray-400">Organizations</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-bold gold-text"><?= $total_badges ?></div>
                                <div class="text-sm text-gray-400">Badges</div>
                            </div>
                        </div>
                    </div>
                    <div class="relative">
                        <img src="http://static.photos/people/320x240/<?= $volunteer_id % 10 + 1 ?>" alt="Volunteer" class="w-48 h-48 rounded-full border-4 border-yellow-500 object-cover">
                        <div class="absolute -bottom-2 -right-2 bg-yellow-600 text-black px-3 py-1 rounded-full text-xs font-bold flex items-center">
                            <i data-feather="star" class="w-3 h-3 mr-1"></i>
                            <?= $tier ?> Tier
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Stats and Badges -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                <!-- Current Applications -->
                <div class="card-glass p-6 rounded-xl lg:col-span-2">
                    <h3 class="text-xl font-bold mb-6">Current Applications</h3>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-4 bg-black bg-opacity-20 rounded-lg">
                            <div>
                                <h4 class="font-medium">Teaching Assistant</h4>
                                <p class="text-sm text-gray-400">Education for All</p>
                            </div>
                            <div class="flex items-center space-x-3">
                                <span class="px-2 py-1 rounded-full bg-yellow-600 bg-opacity-20 text-yellow-300 text-xs">Pending</span>
                                <button class="text-gray-400 hover:text-white">
                                    <i data-feather="more-vertical"></i>
                                </button>
                            </div>
                        </div>
                        <div class="flex items-center justify-between p-4 bg-black bg-opacity-20 rounded-lg">
                            <div>
                                <h4 class="font-medium">Fundraising Coordinator</h4>
                                <p class="text-sm text-gray-400">Health Warriors</p>
                            </div>
                            <div class="flex items-center space-x-3">
                                <span class="px-2 py-1 rounded-full bg-green-600 bg-opacity-20 text-green-300 text-xs">Approved</span>
                                <button class="text-gray-400 hover:text-white">
                                    <i data-feather="more-vertical"></i>
                                </button>
                            </div>
                        </div>
                        <div class="flex items-center justify-between p-4 bg-black bg-opacity-20 rounded-lg">
                            <div>
                                <h4 class="font-medium">Event Volunteer</h4>
                                <p class="text-sm text-gray-400">Green Earth Alliance</p>
                            </div>
                            <div class="flex items-center space-x-3">
                                <span class="px-2 py-1 rounded-full bg-blue-600 bg-opacity-20 text-blue-300 text-xs">Interview</span>
                                <button class="text-gray-400 hover:text-white">
                                    <i data-feather="more-vertical"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="mt-6 text-center">
                        <a href="#" class="text-yellow-400 hover:text-yellow-300 font-medium">View all applications</a>
                    </div>
                </div>
                
                <!-- Badges Earned -->
                <div class="card-glass p-6 rounded-xl">
                    <h3 class="text-xl font-bold mb-6">Your Badges</h3>
                    <div class="grid grid-cols-3 gap-4">
                        <div class="flex flex-col items-center">
                            <div class="w-16 h-16 rounded-full bg-gradient-to-br from-yellow-400 to-yellow-600 flex items-center justify-center mb-2">
                                <i data-feather="award" class="text-black"></i>
                            </div>
                            <span class="text-xs text-center">Dedication Master</span>
                        </div>
                        <div class="flex flex-col items-center">
                            <div class="w-16 h-16 rounded-full bg-gradient-to-br from-gray-300 to-gray-500 flex items-center justify-center mb-2">
                                <i data-feather="clock" class="text-black"></i>
                            </div>
                            <span class="text-xs text-center">100 Hours</span>
                        </div>
                        <div class="flex flex-col items-center">
                            <div class="w-16 h-16 rounded-full bg-gradient-to-br from-yellow-700 to-yellow-900 flex items-center justify-center mb-2">
                                <i data-feather="star" class="text-white"></i>
                            </div>
                            <span class="text-xs text-center">Top Volunteer</span>
                        </div>
                        <div class="flex flex-col items-center">
                            <div class="w-16 h-16 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center mb-2">
                                <i data-feather="heart" class="text-white"></i>
                            </div>
                            <span class="text-xs text-center">Compassion</span>
                        </div>
                        <div class="flex flex-col items-center">
                            <div class="w-16 h-16 rounded-full bg-gradient-to-br from-green-400 to-green-600 flex items-center justify-center mb-2">
                                <i data-feather="users" class="text-white"></i>
                            </div>
                            <span class="text-xs text-center">Team Player</span>
                        </div>
                        <div class="flex flex-col items-center">
                            <div class="w-16 h-16 rounded-full bg-black bg-opacity-30 border border-dashed border-gray-500 flex items-center justify-center mb-2">
                                <i data-feather="plus" class="text-gray-400"></i>
                            </div>
                            <span class="text-xs text-center">Earn more</span>
                        </div>
                    </div>
                    <div class="mt-6">
                        <h4 class="font-medium mb-2">Next Badge</h4>
                        <div class="w-full bg-black bg-opacity-20 rounded-full h-2.5">
                            <div class="bg-yellow-600 h-2.5 rounded-full" style="width: <?= min(($total_hours / 100) * 100, 100) ?>%"></div>
                        </div>
                        <div class="flex justify-between text-xs text-gray-400 mt-1">
                            <span><?= $total_hours ?>/100 hours</span>
                            <span><?= $tier ?> Tier</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Upcoming Shifts -->
            <div class="card-glass rounded-xl overflow-hidden mb-8">
                <div class="p-6 border-b border-gray-800">
                    <h3 class="text-xl font-bold">Upcoming Shifts</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-800">
                        <thead class="bg-black bg-opacity-20">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Organization</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Role</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Date & Time</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Location</th>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-400 uppercase tracking-wider">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800">
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <img class="h-10 w-10 rounded-full" src="http://static.photos/education/200x200/1" alt="">
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium">Education for All</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm">Teaching Assistant</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm">Jun 15, 2023</div>
                                    <div class="text-sm text-gray-400">2:00 PM - 5:00 PM</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm">Downtown Community Center</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <a href="#" class="text-yellow-400 hover:text-yellow-300 mr-3">Details</a>
                                    <a href="#" class="text-red-400 hover:text-red-300">Cancel</a>
                                </td>
                            </tr>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <img class="h-10 w-10 rounded-full" src="http://static.photos/medical/200x200/2" alt="">
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium">Health Warriors</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm">Fundraising Event</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm">Jun 22, 2023</div>
                                    <div class="text-sm text-gray-400">10:00 AM - 2:00 PM</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm">City Park Pavilion</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <a href="#" class="text-yellow-400 hover:text-yellow-300 mr-3">Details</a>
                                    <a href="#" class="text-red-400 hover:text-red-300">Cancel</a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Recent Activity -->
            <div class="card-glass rounded-xl overflow-hidden">
                <div class="p-6 border-b border-gray-800">
                    <h3 class="text-xl font-bold">Recent Activity</h3>
                </div>
                <div class="divide-y divide-gray-800">
                    <div class="p-6">
                        <div class="flex">
                            <div class="flex-shrink-0 mr-4">
                                <div class="h-10 w-10 rounded-full bg-yellow-600 bg-opacity-20 flex items-center justify-center text-yellow-400">
                                    <i data-feather="award"></i>
                                </div>
                            </div>
                            <div>
                                <p class="text-sm">
                                    <span class="font-medium">You earned the "Dedication Master" badge</span> for completing 10 projects with Education for All.
                                </p>
                                <p class="text-xs text-gray-400 mt-1">2 days ago</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex">
                            <div class="flex-shrink-0 mr-4">
                                <div class="h-10 w-10 rounded-full bg-green-600 bg-opacity-20 flex items-center justify-center text-green-400">
                                    <i data-feather="check-circle"></i>
                                </div>
                            </div>
                            <div>
                                <p class="text-sm">
                                    <span class="font-medium">Application approved!</span> You've been selected as a Teaching Assistant for Education for All.
                                </p>
                                <p class="text-xs text-gray-400 mt-1">5 days ago</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex">
                            <div class="flex-shrink-0 mr-4">
                                <div class="h-10 w-10 rounded-full bg-blue-600 bg-opacity-20 flex items-center justify-center text-blue-400">
                                    <i data-feather="clock"></i>
                                </div>
                            </div>
                            <div>
                                <p class="text-sm">
                                    <span class="font-medium">New opportunity available</span> Health Warriors is looking for Fundraising Coordinators.
                                </p>
                                <p class="text-xs text-gray-400 mt-1">1 week ago</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Sidebar toggle functionality
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('mainContent');
            
            sidebar.classList.toggle('sidebar-collapsed');
            mainContent.classList.toggle('main-content-collapsed');
            
            const icon = this.querySelector('i');
            if (sidebar.classList.contains('sidebar-collapsed')) {
                icon.setAttribute('data-feather', 'chevron-right');
            } else {
                icon.setAttribute('data-feather', 'chevron-left');
            }
            feather.replace();
        });

        // Initialize feather icons
        feather.replace();
    </script>
</body>
</html>
