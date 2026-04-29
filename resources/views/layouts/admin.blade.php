{{-- resources/views/layouts/admin.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - TopUpPulsa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        {{-- Sidebar --}}
        <div class="w-64 bg-indigo-800 text-white">
            <div class="p-6">
                <h2 class="text-2xl font-bold">Admin Panel</h2>
            </div>
            <nav class="mt-6">
                <a href="{{ route('admin.portfolios.index') }}" class="block py-3 px-6 hover:bg-indigo-700 transition">
                    <i class="fas fa-folder-open mr-2"></i> Portofolio
                </a>
                <a href="{{ route('admin.social.index') }}" class="block py-3 px-6 hover:bg-indigo-700 transition">
                    <i class="fas fa-share-alt mr-2"></i> Social Media
                </a>
            </nav>
        </div>

        {{-- Main Content --}}
        <div class="flex-1 overflow-y-auto">
            <div class="bg-white shadow-md p-4">
                <h1 class="text-2xl font-semibold">@yield('title')</h1>
            </div>
            <div class="p-6">
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif
                @yield('content')
            </div>
        </div>
    </div>
</body>
</html>