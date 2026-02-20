<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - API Auth</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        darkBg: '#0f172a',
                        cardBg: '#1e293b',
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-darkBg text-gray-200 font-sans leading-normal tracking-normal min-h-screen">

<!-- Decorative glowing circles -->
<div class="fixed top-0 left-0 w-full h-96 bg-gradient-to-b from-blue-900/20 to-transparent pointer-events-none"></div>

<nav class="bg-cardBg/80 backdrop-blur-lg border-b border-gray-800 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <div class="flex items-center space-x-3">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <span class="font-bold text-xl text-white tracking-tight">API Client</span>
            </div>
            <div class="flex items-center space-x-4">
                <div class="hidden sm:flex items-center space-x-2 mr-2">
                    <div class="w-8 h-8 rounded-full bg-gray-700 border border-gray-600 flex items-center justify-center">
                        <span id="nav-initial" class="text-sm font-semibold text-white">?</span>
                    </div>
                    <span id="user-greeting" class="text-sm font-medium text-gray-300">Loading...</span>
                </div>
                <button id="logoutBtn" class="bg-gray-800 hover:bg-red-500/20 text-gray-300 hover:text-red-400 border border-gray-700 hover:border-red-500/50 font-medium py-2 px-4 rounded-lg text-sm transition-all duration-300 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Logout
                </button>
            </div>
        </div>
    </div>
</nav>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 relative z-10">
    <div id="loading" class="flex flex-col items-center justify-center py-20">
        <div class="w-12 h-12 border-4 border-gray-700 border-t-blue-500 rounded-full animate-spin"></div>
        <p class="mt-4 text-gray-400 font-medium">Authenticating & fetching your profile...</p>
    </div>

    <div id="dashboard-content" class="hidden">
        
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-white mb-2">Welcome back!</h1>
            <p class="text-gray-400">Manage your profile and API tokens securely here.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Profile Card -->
            <div class="md:col-span-2 bg-cardBg rounded-2xl border border-gray-800 shadow-xl overflow-hidden">
                <div class="p-6 border-b border-gray-800 flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-white flex items-center">
                        <svg class="w-5 h-5 mr-2 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        Profile Information
                    </h3>
                    <span class="px-3 py-1 text-xs font-semibold bg-green-500/10 text-green-400 border border-green-500/20 rounded-full">Active status</span>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-6 gap-x-8">
                        <div>
                            <p class="text-sm font-medium text-gray-400 mb-1">Account ID</p>
                            <div class="flex items-center text-gray-200">
                                <code id="profile-id" class="px-2 py-1 bg-gray-900 rounded text-sm text-blue-300"></code>
                            </div>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-400 mb-1">Full Name</p>
                            <p id="profile-name" class="text-white font-medium"></p>
                        </div>
                        <div class="sm:col-span-2">
                            <p class="text-sm font-medium text-gray-400 mb-1">Email Address</p>
                            <div class="flex items-center">
                                <p id="profile-email" class="text-white font-medium mr-3"></p>
                                <span class="bg-blue-500/20 text-blue-400 text-xs px-2 py-0.5 rounded border border-blue-500/20">Verified</span>
                            </div>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-400 mb-1">Member Since</p>
                            <p id="profile-created" class="text-white font-medium"></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Security Info Card -->
            <div class="bg-gradient-to-b from-blue-900/30 to-cardBg rounded-2xl border border-gray-800 shadow-xl p-6 relative overflow-hidden flex flex-col justify-between">
                <div class="absolute top-0 right-0 w-32 h-32 bg-blue-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 transform translate-x-10 -translate-y-10"></div>
                
                <div>
                    <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        Security Status
                    </h3>
                    <p class="text-sm text-gray-300 leading-relaxed">
                        You are currently authenticated using a secure <span class="font-bold text-white">Sanctum Token</span>.
                        Your session is fully secured and encrypted.
                    </p>
                </div>
                
                <div class="mt-8 pt-4 border-t border-gray-800/50">
                    <p class="text-xs text-gray-500 flex items-center">
                        <svg class="w-4 h-4 mr-1 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                        Connection secured
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const token = localStorage.getItem('auth_token');

if (!token) {
    window.location.href = '/login';
}

async function fetchUser() {
    try {
        const response = await fetch('/api/user', {
            method: 'GET',
            headers: {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json'
            }
        });

        if (response.ok) {
            const user = await response.json();
            
            // Populate UI
            document.getElementById('user-greeting').textContent = `Hello, ${user.name.split(' ')[0]}`;
            document.getElementById('nav-initial').textContent = user.name.charAt(0).toUpperCase();
            
            document.getElementById('profile-id').textContent = `#${user.id}`;
            document.getElementById('profile-name').textContent = user.name;
            document.getElementById('profile-email').textContent = user.email;
            
            const date = new Date(user.created_at);
            const options = { year: 'numeric', month: 'long', day: 'numeric' };
            document.getElementById('profile-created').textContent = date.toLocaleDateString(undefined, options);
            
            // Show content
            document.getElementById('loading').classList.add('hidden');
            document.getElementById('dashboard-content').classList.remove('hidden');
        } else {
            handleLogout();
        }
    } catch (error) {
        console.error('Error fetching user data:', error);
        alert('Failed to connect to the server.');
    }
}

function handleLogout() {
    localStorage.removeItem('auth_token');
    window.location.href = '/login';
}

document.getElementById('logoutBtn').addEventListener('click', async () => {
    const btn = document.getElementById('logoutBtn');
    const originalContent = btn.innerHTML;
    btn.innerHTML = 'Logging out...';
    btn.disabled = true;

    try {
        await fetch('/api/logout', {
            method: 'POST',
            headers: {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json'
            }
        });
        handleLogout();
    } catch (error) {
        console.error('Logout error:', error);
        handleLogout();
    }
});

fetchUser();
</script>

</body>
</html>
