{{-- <x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout> --}}


{{-- ---------------------------------------------------- --}}

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="{{asset('/styles/login.css')}}">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>    

    <title>ERP System</title>
</head>
<body>

    <div class="container" id="container">
        <!-- <div class="form-container sign-up">
            <form>
                <h1>Create Account</h1>
                <div class="social-icons">
                    <a href="#" class="icons"><i class='bx bxl-google'></i></a>
                    <a href="#" class="icons"><i class='bx bxl-facebook'></i></a>
                    <a href="#" class="icons"><i class='bx bxl-github'></i></a>
                    <a href="#" class="icons"><i class='bx bxl-linkedin'></i></a>
                </div>
                <span>Register with E-mail</span>
                <input type="text" placeholder="Enter Your Name" required>
                <input type="email" placeholder="Enter Your E-mail" required>
                <input type="password" placeholder="Enter Your Password" required>
                <input type="password" placeholder="Confirm Password" required>
                <button>Sign Up</button>
            </form>
        </div> -->

        <div class="form-container sign-in">

            <form method="POST" action="{{ route('login') }}">
                @csrf
        
                <h1>Sign In</h1>
                <!-- <div class="social-icons">
                    <a href="#" class="icons"><i class='bx bxl-google'></i></a>
                    <a href="#" class="icons"><i class='bx bxl-facebook'></i></a>
                    <a href="#" class="icons"><i class='bx bxl-github'></i></a>
                    <a href="#" class="icons"><i class='bx bxl-linkedin'></i></a>
                </div> -->
                <span>Login With Email & Password</span>
                <input type="email" name="email" placeholder="Enter Your E-mail" required>
                <input type="password" name="password" placeholder="Enter Your Password" required>
                <a href="#">Forgot Password?</a>
                <button type="submit" >Sign In</button>

            </form>

        </div>


        <div class="toggle-container">
            <div class="toggle">
                <!-- <div class="toggle-panel toggle-left">
                    <h1>Welcome to the Inventory Management System</h1>
                    <p>Sign in With Email & Passowrd.</p>
                    <button class="hidden" id="login">Sign In</button>
                </div> -->
                <div class="toggle-panel toggle-right">
                    <img src="./images/qr.png">
                    <h1 class="toggle-panel-heading">Welcome to ERP System</h1>
                    <p>Enter your details and start journey with us.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- <script src="/script/login.js"></script> -->
</body>

</html>