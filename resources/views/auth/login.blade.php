<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - API Auth</title>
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
<body class="bg-darkBg text-gray-200 flex items-center justify-center min-h-screen relative overflow-hidden">

<!-- Decorative glowing circles -->
<div class="absolute top-0 right-1/4 w-96 h-96 bg-indigo-500 rounded-full mix-blend-multiply filter blur-[128px] opacity-20 animate-pulse"></div>
<div class="absolute bottom-0 left-1/4 w-96 h-96 bg-purple-500 rounded-full mix-blend-multiply filter blur-[128px] opacity-20 animate-pulse" style="animation-delay: 2s;"></div>

<div class="bg-cardBg/80 backdrop-blur-xl border border-gray-700/50 p-8 rounded-2xl shadow-2xl w-full max-w-md relative z-10">
    <div class="text-center mb-8">
        <div class="w-16 h-16 bg-gradient-to-tr from-blue-500 to-purple-600 rounded-2xl mx-auto flex items-center justify-center mb-4 shadow-lg shadow-blue-500/20">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
        </div>
        <h2 class="text-3xl font-bold text-white tracking-tight">Welcome Back</h2>
        <p class="text-gray-400 text-sm mt-2">Sign in to access your dashboard</p>
    </div>
    
    <div id="error-message" class="hidden bg-red-500/10 border border-red-500/50 text-red-400 px-4 py-3 rounded-xl relative mb-6 text-sm flex items-center" role="alert">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        <span class="block sm:inline" id="error-text"></span>
    </div>

    <form id="loginForm" class="space-y-5">
        <div>
            <label class="block text-gray-300 text-sm font-medium mb-1.5" for="email">Email Address</label>
            <input class="w-full bg-gray-900/50 border border-gray-700 rounded-xl px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition-all duration-300" id="email" type="email" placeholder="john@example.com" required>
        </div>
        <div>
            <div class="flex justify-between items-center mb-1.5">
                <label class="block text-gray-300 text-sm font-medium" for="password">Password</label>
                <a href="#" class="text-xs text-blue-400 hover:text-blue-300 transition-colors">Forgot password?</a>
            </div>
            <input class="w-full bg-gray-900/50 border border-gray-700 rounded-xl px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition-all duration-300" id="password" type="password" placeholder="••••••••" required>
        </div>
        
        <div class="pt-2">
            <button class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white font-semibold py-3 px-4 rounded-xl shadow-lg hover:shadow-blue-500/30 transition-all duration-300 transform hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-gray-900" type="submit">
                Sign In
            </button>
        </div>
        <div class="text-center mt-6">
            <p class="text-sm text-gray-400">
                Don't have an account? 
                <a href="/register" class="font-medium text-blue-400 hover:text-blue-300 transition-colors">Create one now</a>
            </p>
        </div>
    </form>
</div>

<script>
// Check if already logged in
if (localStorage.getItem('auth_token')) {
    window.location.href = '/dashboard';
}

document.getElementById('loginForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const submitBtn = e.target.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerText;
    submitBtn.innerText = 'Signing in...';
    submitBtn.disabled = true;

    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;
    const errorDiv = document.getElementById('error-message');
    const errorText = document.getElementById('error-text');

    errorDiv.classList.add('hidden');

    try {
        const response = await fetch('/api/login', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                email,
                password
            })
        });

        const data = await response.json();

        if (response.ok) {
            localStorage.setItem('auth_token', data.access_token);
            window.location.href = '/dashboard';
        } else {
            let errorMessage = data.message || 'Login failed.';
            if (data.errors) {
                const firstErrorKey = Object.keys(data.errors)[0];
                errorMessage = data.errors[firstErrorKey][0];
            }
            errorText.textContent = errorMessage;
            errorDiv.classList.remove('hidden');
        }
    } catch (error) {
        errorText.textContent = 'An expected error occurred. Please try again.';
        errorDiv.classList.remove('hidden');
    } finally {
        submitBtn.innerText = originalText;
        submitBtn.disabled = false;
    }
});
</script>

</body>
</html>
