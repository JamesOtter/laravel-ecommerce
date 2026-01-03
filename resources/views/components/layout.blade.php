<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    {{-- Styles / Scripts --}}
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script>
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

    <title>@yield('title')</title>
    @php
        date_default_timezone_set("Asia/Kuala_Lumpur");
    @endphp
</head>

<body class="min-h-screen flex flex-col">
{{-- Nav Bar --}}
<nav class="relative bg-gray-800">
    <div class="mx-auto max-w-7xl px-2 sm:px-6 lg:px-8">
        <div class="relative flex h-16 items-center justify-between">
            <div class="flex flex-1 items-center justify-center sm:items-stretch sm:justify-start">
                <div class="flex shrink-0 items-center">
                    <img src="https://tailwindcss.com/plus-assets/img/logos/mark.svg?color=indigo&shade=500" alt="Your Company" class="h-8 w-auto" />
                </div>
                <div class="hidden sm:ml-6 sm:block">
                    <div class="flex space-x-4">
                        <!-- Current: "bg-gray-900 text-white", Default: "text-gray-300 hover:bg-white/5 hover:text-white" -->
                        <x-nav-link href="{{ route('catalogue.index') }}" :active="request()->is('catalogue') || request()->is('/')">Catalogue</x-nav-link>
                        <x-nav-link href="{{ route('orders.index') }}" :active="request()->is('orders')">My Orders</x-nav-link>
                    </div>
                </div>
            </div>
            <div class="flex gap-5">
                <a href="{{ route('cart.index') }}">
                    <div id="countCartApp" class="indicator">
{{--                        @if($cartCount > 0)--}}
{{--                            <span class="indicator-item badge badge-secondary">{{ $cartCount }}</span>--}}
{{--                        @endif--}}
                        <span v-if="cartCount > 0" class="indicator-item badge badge-secondary">@{{ cartCount }}</span>
                        <button class="btn">
                            <svg class="w-6 h-6 text-gray-800" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                <path fill-rule="evenodd" d="M4 4a1 1 0 0 1 1-1h1.5a1 1 0 0 1 .979.796L7.939 6H19a1 1 0 0 1 .979 1.204l-1.25 6a1 1 0 0 1-.979.796H9.605l.208 1H17a3 3 0 1 1-2.83 2h-2.34a3 3 0 1 1-4.009-1.76L5.686 5H5a1 1 0 0 1-1-1Z" clip-rule="evenodd"/>
                            </svg>
                            Cart
                        </button>
                    </div>
                </a>
                @auth
                    <!-- Profile dropdown -->
                    <div class="relative ml-3 place-self-center">
                        <div>
                            <button
                                type="button"
                                class="relative flex max-w-xs items-center rounded-full bg-gray-800 text-sm focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-gray-800"
                                id="user-menu-button"
                                aria-expanded="false"
                                aria-haspopup="true"
                                onclick="toggleDropdown()"
                            >
                                <span class="absolute -inset-1.5"></span>
                                <span class="sr-only">Open user menu</span>
                                <img
                                    class="size-8 rounded-full"
                                    src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80"
                                    alt=""
                                >
                            </button>
                        </div>

                        <div
                            id="user-menu-dropdown"
                            class="absolute right-0 z-12 mt-5 w-48 origin-top-right rounded-md bg-white py-1 shadow-lg ring-1 ring-gray-300 focus:outline-none hidden"
                            role="menu"
                            aria-orientation="vertical"
                            aria-labelledby="user-menu-button"
                            tabindex="-1"
                        >
                            <a href="{{ route('logout') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-red-500 hover:text-white outline-none" role="menuitem" tabindex="-1" id="user-menu-item-2">Log out</a>
                        </div>
                    </div>
                @endauth

                @guest
                    <div class="flex flex-nowrap text-white place-self-center">
                        <div>
                            <a href="{{ route('loginForm') }}" class="mx-2 px-4 py-2 rounded-md {{ request()->is('login') ? "bg-white text-black" : "text-white hover:bg-gray-700" }}">Log In</a>|
                        </div>
                        <div>
                            <a href="{{ route('registerForm') }}" class="mx-2 px-4 py-2 rounded-md {{ request()->is('register') ? "bg-white text-black" : "text-white hover:bg-gray-700" }}">Register</a>
                        </div>
                    </div>
                @endguest
            </div>
        </div>
    </div>
</nav>
{{-- End Nav Bar --}}

{{-- Header --}}
<header class="bg-white shadow">
    <div class="mx-auto max-w-7xl px-2 py-3 sm:px-6 lg:px-8">
        @yield('heading')
    </div>
</header>
{{-- End Header --}}

{{-- Main Content --}}
<main class="flex-grow">
{{--    Toast--}}
    <div id="toastApp" class="fixed top-4 right-4 z-50">
        <div v-if="visible" class="toast toast-top toast-center">
            <div class="alert alert-success">
                <span>@{{ message }}</span>
            </div>
        </div>
    </div>

    <div class="mx-auto max-w-7xl px-2 py-4 sm:px-6 lg:px-8">
        @yield('content')
    </div>
</main>
{{-- End Main Content --}}

{{-- Footer --}}
<footer class="bg-gray-800 text-white py-6 rounded-xl m-2">
    <div class="container mx-auto px-6">
        <div class="flex flex-col md:flex-row justify-between items-center">
            <!-- Copyright Notice -->
            <div class="mb-4 md:mb-0">
                <p class="text-sm">
                    &copy; {{ date('Y') }} eCommerce. All rights reserved.
                </p>
            </div>

            <!-- Footer Links -->
            <div class="flex space-x-4">
                <a href="#" class="text-sm hover:text-gray-400">Privacy Policy</a>
                <a href="#" class="text-sm hover:text-gray-400">Terms of Service</a>
                <a href="#" class="text-sm hover:text-gray-400">Contact Us</a>
            </div>
        </div>
    </div>
</footer>
{{-- End Footer --}}

{{-- Javascript --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    const store = Vue.reactive({ cartCount: {{ $cartCount ?? 0 }} });

    const countCartApp = Vue.createApp({
        setup() {
            return Vue.toRefs(store);
        }
    }).mount('#countCartApp');

    const toastApp = Vue.createApp({
        data() {
            return {
                message: '',
                visible: false,
            }
        },
        methods: {
            showToast(msg) {
                this.message = msg;
                this.visible = true;

                // auto hide after 3 seconds
                setTimeout(() => this.visible = false, 3000);
            }
        }
    }).mount('#toastApp');

</script>
<script>
    // Dropdown user menu
    function toggleDropdown() {
    const dropdown = document.getElementById('user-menu-dropdown');
        dropdown.classList.toggle('hidden');
    }

    // Close the dropdown if clicked outside
    document.addEventListener('click', function (event) {
        const dropdown = document.getElementById('user-menu-dropdown');
        const button = document.getElementById('user-menu-button');
        if (!button.contains(event.target) && !dropdown.contains(event.target)) {
            dropdown.classList.add('hidden');
        }
    });
</script>
@yield('custom-js')
{{-- End Javascript --}}

</body>
</html>
