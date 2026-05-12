<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Parcel & Delivery Management System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="font-family: sans-serif; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; background: #f8fafc;">
    <div style="text-align: center; padding: 2rem;">
        <h1 style="font-size: 2rem; font-weight: 700; margin-bottom: 1rem;">📦 Parcel Delivery System</h1>
        <p style="color: #706f6c; margin-bottom: 2rem;">Fast, reliable and affordable local parcel delivery</p>
        <div style="display: flex; gap: 1rem; justify-content: center;">
            @auth
                <a href="{{ 
                    auth()->user()->role === 'admin' ? route('admin.dashboard') : 
                    (auth()->user()->role === 'driver' ? route('driver.dashboard') : 
                    route('customer.dashboard')) 
                }}" style="padding: 0.6rem 1.5rem; background: #1b1b18; color: #fff; border-radius: 6px; text-decoration: none;">
                    Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" style="padding: 0.6rem 1.5rem; border: 1px solid #1b1b18; border-radius: 6px; text-decoration: none; color: #1b1b18;">
                    Log in
                </a>
                <a href="{{ route('register') }}" style="padding: 0.6rem 1.5rem; background: #f53003; color: #fff; border-radius: 6px; text-decoration: none;">
                    Register
                </a>
            @endauth
        </div>
    </div>
</body>
</html>