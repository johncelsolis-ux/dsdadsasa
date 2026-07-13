<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'AMBATUGROW ERP') · Purchase Requisition & Approval</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <style>
        :root{
            --green-900:#1c3820;
            --green-800:#1f4223;
            --green-700:#25502a;
            --green-600:#2f6435;
            --green-active:#3d7f43;
            --blue-600:#2563eb;
            --blue-700:#1d4ed8;
            --bg-page:#f4f5f7;
        }
        body{ font-family:'Inter',sans-serif; background:var(--bg-page); }
        .sidebar{ background:linear-gradient(180deg,var(--green-900),var(--green-700)); }
        .nav-item{ color:#d7e6d9; transition:.15s; }
        .nav-item:hover{ background:rgba(255,255,255,.08); color:#fff; }
        .nav-item.active{ background:var(--green-active); color:#fff; box-shadow: inset 3px 0 0 #ffffff; }
        .btn-primary{ background:var(--blue-600); }
        .btn-primary:hover{ background:var(--blue-700); }
        .card{ background:#fff; border:1px solid #e5e7eb; border-radius:.75rem; }
        ::-webkit-scrollbar{ width:8px; height:8px; }
        ::-webkit-scrollbar-thumb{ background:#c9ccd1; border-radius:8px; }
        [x-cloak]{ display:none !important; }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen flex text-slate-800">

    {{-- Sidebar --}}
    <aside class="sidebar w-60 shrink-0 min-h-screen flex flex-col py-5 px-4 text-sm">
        <div class="flex items-center gap-3 px-2 mb-8">
            <div class="w-9 h-9 rounded-md bg-white shrink-0"></div>
            <div class="leading-tight">
                <p class="text-white font-bold tracking-wide text-[13px]">AMBATUGROW</p>
                <p class="text-[10px] text-green-200 tracking-widest">ERP SYSTEM</p>
            </div>
        </div>

        <nav class="flex-1 space-y-1">
            <a href="{{ route('requisitions.create') }}" class="nav-item {{ request()->routeIs('requisitions.create') ? 'active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-md">
                <i class="fa-solid fa-plus w-4 text-center"></i> Create PO
            </a>
            <a href="{{ route('requisitions.tracking') }}" class="nav-item {{ request()->routeIs('requisitions.tracking') ? 'active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-md">
                <i class="fa-solid fa-diagram-project w-4 text-center"></i> Tracking
            </a>
            <a href="{{ route('requisitions.tracking') }}" class="nav-item {{ request()->routeIs('requisitions.route*') ? 'active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-md">
                <i class="fa-solid fa-cart-shopping w-4 text-center"></i> Order Management
            </a>
            <a href="{{ route('approvals.index') }}" class="nav-item {{ request()->routeIs('approvals.*') ? 'active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-md">
                <i class="fa-solid fa-square-check w-4 text-center"></i> Approvals
            </a>
            <a href="#" class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-md">
                <i class="fa-solid fa-file-invoice-dollar w-4 text-center"></i> Payments
            </a>
        </nav>

        <div class="space-y-1 pt-4 border-t border-white/10">
            <a href="#" class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-md">
                <i class="fa-solid fa-gear w-4 text-center"></i> Settings
            </a>
            <a href="#" class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-md">
                <i class="fa-solid fa-circle-question w-4 text-center"></i> Support
            </a>
        </div>
    </aside>

    {{-- Main --}}
    <div class="flex-1 min-h-screen flex flex-col">
        @include('partials.topbar')

        <main class="flex-1 p-6">
            @if (session('status'))
                <div class="mb-4 rounded-lg bg-green-50 border border-green-200 text-green-700 px-4 py-2.5 text-sm">
                    <i class="fa-solid fa-circle-check mr-1.5"></i>{{ session('status') }}
                </div>
            @endif
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
