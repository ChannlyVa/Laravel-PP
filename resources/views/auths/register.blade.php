<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Register</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">
    <div class="flex justify-center items-center min-h-screen bg-gray-200 p-4">
        <div class="w-full md:w-[800px] flex flex-col md:flex-row rounded-lg shadow-lg ">
            <div class="w-full md:w-1/2 bg-black p-8 rounded-t-lg md:rounded-l-lg md:rounded-tr-none text-white">
                <div class="flex flex-col justify-center items-center h-full">
                    <h2 class="text-3xl font-bold mb-4">Welcome!</h2>
                    <p class="text-center text-blue-100">
                        Create your account to get started
                    </p>
                </div>
            </div>

            <div class="w-full md:w-1/2 bg-white p-8 rounded-b-lg md:rounded-r-lg md:rounded-bl-none">
                <h1 class="text-2xl font-bold mb-6 text-center text-gray-800">Create Account</h1>

                @if (session('error'))
                    <div class="mb-4 p-4 text-sm text-red-800 rounded-lg bg-red-50" role="alert">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('register') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="mb-4">
                        <label for="name" class="block mb-2 text-sm font-medium text-gray-900">Name</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}"
                            class="bg-gray-50 border  text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 @error('name') border-red-500 @enderror"
                            placeholder="Enter your name">
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="email" class="block mb-2 text-sm font-medium text-gray-900">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                            class="bg-gray-50 border text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 @error('email') border-red-500 @enderror"
                            placeholder="Enter your email">
                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password" class="block mb-2 text-sm font-medium text-gray-900">Password</label>
                        <input type="password" id="password" name="password"
                            class="bg-gray-50 border text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 @error('password') border-red-500 @enderror"
                            placeholder="Enter your password">
                        @error('password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="block mb-2 text-sm font-medium text-gray-900">Confirm
                            Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                            placeholder="Confirm your password">
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                            class="w-full py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200 font-medium text-sm">
                            Register
                        </button>
                    </div>

                    <div class="flex items-center justify-center space-x-1 pt-4">
                        <span class="text-gray-600">Already have an account?</span>
                        <a href="{{ route('login-form') }}"
                            class="text-blue-600 hover:text-blue-700 font-medium">Login</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>
