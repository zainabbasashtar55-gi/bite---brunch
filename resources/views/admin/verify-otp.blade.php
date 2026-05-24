<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Verify OTP | PineBook Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }

        .otp-input {
            letter-spacing: 0.5em;
            font-variant-numeric: tabular-nums;
        }

        .countdown {
            font-variant-numeric: tabular-nums;
        }

        @keyframes pulse-ring {
            0% {
                transform: scale(0.8);
                opacity: 0.5;
            }

            100% {
                transform: scale(1.3);
                opacity: 0;
            }
        }

        .pulse-ring {
            animation: pulse-ring 2s cubic-bezier(0.215, 0.61, 0.355, 1) infinite;
        }
    </style>
</head>

<body class="gradient-bg min-h-screen flex items-center justify-center p-4">

    <div class="glass-card w-full max-w-md rounded-2xl shadow-2xl p-8 md:p-10">

        <!-- Debug Info (remove in production) -->
        @if (app()->environment('local'))
            <div class="mb-4 p-2 bg-yellow-100 text-yellow-800 text-xs rounded font-mono">
                CSRF: {{ csrf_token() ? '✅ Present' : '❌ MISSING' }}<br>
                Session: {{ session()->getId() ? '✅ Active' : '❌ NONE' }}<br>
                Email: {{ Session::get('admin_email') ?? '❌ NOT SET' }}
            </div>
        @endif

        <!-- Header -->
        <div class="text-center mb-8">
            <div class="relative w-16 h-16 mx-auto mb-4">
                <div class="absolute inset-0 bg-green-500 rounded-2xl pulse-ring opacity-30"></div>
                <div
                    class="relative w-16 h-16 bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl flex items-center justify-center shadow-lg">
                    <i class="fas fa-envelope-open-text text-white text-2xl"></i>
                </div>
            </div>
            <h1 class="text-2xl font-bold text-gray-900">Verify OTP</h1>
            <p class="text-gray-500 text-sm mt-1">Secure Authentication</p>
        </div>

        <!-- Email Info -->
        <div class="bg-indigo-50 border border-indigo-100 rounded-xl p-4 mb-6">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-shield-alt text-indigo-600"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-xs text-gray-500 uppercase tracking-wide font-medium">OTP Sent To</p>
                    <p class="text-sm font-semibold text-indigo-900 truncate">
                        {{ $maskedEmail ?? 'your email' }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Alerts -->
        @if (session('success'))
            <div
                class="mb-4 p-3 bg-green-50 border border-green-200 rounded-lg text-green-700 text-sm flex items-center">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}
            </div>
        @endif

        @if (session('info'))
            <div
                class="mb-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg text-yellow-700 text-sm flex items-center">
                <i class="fas fa-info-circle mr-2"></i>
                {{ session('info') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg text-red-700 text-sm">
                @foreach ($errors->all() as $error)
                    <div class="flex items-center mb-1 last:mb-0">
                        <i class="fas fa-exclamation-circle mr-2 text-xs"></i>
                        {{ $error }}
                    </div>
                @endforeach
            </div>
        @endif

        <!-- OTP Form -->
        <form action="{{ route('admin.otp.verify') }}" method="POST">
            @csrf

            <div class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2 text-center">
                        Enter 6-Digit Code
                    </label>
                    <div class="relative">
                        <input type="text" name="otp" required maxlength="6" inputmode="numeric"
                            pattern="[0-9]{6}"
                            class="w-full px-4 py-4 text-center text-3xl font-bold text-gray-900 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-green-500 focus:ring-4 focus:ring-green-100 transition otp-input"
                            placeholder="000000" oninput="this.value = this.value.replace(/[^0-9]/g, '')" autofocus>
                        <div class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400">
                            <i class="fas fa-keyboard"></i>
                        </div>
                    </div>
                    <p class="text-xs text-gray-400 text-center mt-2">
                        <i class="fas fa-clock mr-1"></i> Code expires in <span
                            class="countdown font-mono font-bold text-green-600">05:00</span>
                    </p>
                </div>

                <button type="submit"
                    class="w-full py-3.5 bg-gradient-to-r from-green-600 to-emerald-600 text-white rounded-xl font-semibold hover:from-green-700 hover:to-emerald-700 transition shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                    <i class="fas fa-check-circle mr-2"></i> Verify & Login
                </button>
            </div>
        </form>

        <!-- Resend Section -->
        <div class="mt-6 text-center space-y-3">
            <div id="timerContainer">
                <p class="text-sm text-gray-500">
                    Didn't receive code?
                    <span class="countdown font-mono font-bold text-gray-700">05:00</span>
                </p>
            </div>

            <form action="{{ route('admin.otp.resend') }}" method="POST" id="resendForm" class="hidden">
                @csrf
                <button type="submit"
                    class="inline-flex items-center px-4 py-2 bg-indigo-50 text-indigo-600 rounded-lg text-sm font-medium hover:bg-indigo-100 transition">
                    <i class="fas fa-redo mr-2"></i> Resend OTP
                </button>
            </form>

            <div class="pt-2 border-t border-gray-100">
                <a href="{{ route('admin.login') }}"
                    class="text-sm text-gray-500 hover:text-gray-700 transition inline-flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i> Back to login
                </a>
            </div>
        </div>
    </div>

    <script>
        // Countdown timer
        let timeLeft = 300; // 5 minutes in seconds
        const timerEl = document.querySelectorAll('.countdown');
        const timerContainer = document.getElementById('timerContainer');
        const resendForm = document.getElementById('resendForm');

        function updateTimer() {
            const mins = Math.floor(timeLeft / 60);
            const secs = timeLeft % 60;
            const formatted = `${mins.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;

            timerEl.forEach(el => el.textContent = formatted);

            if (timeLeft <= 0) {
                timerContainer.classList.add('hidden');
                resendForm.classList.remove('hidden');
                clearInterval(interval);
            }
            timeLeft--;
        }

        const interval = setInterval(updateTimer, 1000);
        updateTimer();

        // Auto-focus and move between inputs (if you want individual boxes later)
        document.querySelector('input[name="otp"]').addEventListener('input', function(e) {
            if (this.value.length === 6) {
                // Optional: auto-submit when 6 digits entered
                // this.form.submit();
            }
        });
    </script>

</body>

</html>
