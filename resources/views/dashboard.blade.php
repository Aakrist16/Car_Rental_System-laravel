
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Car Rental</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-100">

    <!-- Navbar -->
    <nav class="bg-gray-900 px-6 py-4 text-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between">
            <h1 class="text-xl font-bold">Car Rental System</h1>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="rounded-lg bg-blue-600 px-4 py-2 hover:bg-blue-700">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    <!-- Dashboard Content -->
    <main class="mx-auto max-w-7xl px-6 py-10">

        <div class="rounded-xl bg-white p-8 shadow-sm">
            <h2 class="text-3xl font-bold text-gray-900">
                Welcome, {{ Auth::user()->name }}!
            </h2>

            <p class="mt-2 text-gray-500">
                Welcome to your Car Rental Dashboard.
            </p>
        </div>

        <!-- Dashboard Cards -->
        <div class="mt-8 grid gap-6 md:grid-cols-3">

            <div class="rounded-xl bg-white p-6 shadow-sm">
                <h3 class="text-lg font-semibold text-gray-800">Browse Cars</h3>
                <p class="mt-2 text-sm text-gray-500">
                    Explore available rental cars.
                </p>
            </div>

            <div class="rounded-xl bg-white p-6 shadow-sm">
                <h3 class="text-lg font-semibold text-gray-800">My Bookings</h3>
                <p class="mt-2 text-sm text-gray-500">
                    View your booking history.
                </p>
            </div>

            <div class="rounded-xl bg-white p-6 shadow-sm">
                <h3 class="text-lg font-semibold text-gray-800">My Profile</h3>
                <p class="mt-2 text-sm text-gray-500">
                    Manage your account details.
                </p>
            </div>

        </div>

    </main>

</body>
</html>
