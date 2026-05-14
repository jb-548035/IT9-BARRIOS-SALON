<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Tailwind CSS -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gray-100">
        {{--Navigation Bar--}}
        <nav class="bg-pink-500 text-white p-4">
            <div class="container mx-auto flex gap-4">
                <a href="{{route('dashboard')}}">Dashboard</a>
                <a href="{{route('services.index')}}">Services</a>
                <a href="{{route('appointments.index')}}">Appointments</a>
                <a href="{{route('payments.index')}}">Payments</a>

                {{--Logout--}}
                <form method="POST" action="{{route('logout')}}">
                    @csrf
                    <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">Logout</button>
                </form>

            </div>
        </nav>

        {{--Main Content--}}
        <div class="container mx-auto mt-6 p-4">
            {{--Success Message--}}
            @if(session('success'))
                <div class="bg-green-200 text-green-800 p-4 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            {{--Validation Errors--}}
            @if($errors->any())
                <div class="bg-red-200 text-red-800 p-4 rounded mb-4">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{--Page Content--}}
            @hasSection('content')
                @yield('content')
            @else
                {{ $slot }}
            @endif

        </div>
    </body>
</html>
