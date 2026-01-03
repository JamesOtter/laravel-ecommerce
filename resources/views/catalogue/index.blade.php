<x-layout>
    @section('title','Catalogue')

    @section('heading')
        <div class="flex gap-10">
            <h1 class="text-3xl font-bold">
                Products
            </h1>
            <form action="{{ route('catalogue.index') }}" method="GET">
                <label class="input">
                    <svg class="h-[1em] opacity-50" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <g
                            stroke-linejoin="round"
                            stroke-linecap="round"
                            stroke-width="2.5"
                            fill="none"
                            stroke="currentColor"
                        >
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.3-4.3"></path>
                        </g>
                    </svg>
                    <input
                        name="search"
                        type="search"
                        class="grow"
                        placeholder="Search products"
                        value="{{ request('search') }}"
                    />
                </label>
            </form>
        </div>
    @endsection

    @section('content')
{{--        Toast Response--}}
        @if(session("success"))
            <div id="toast" class="toast toast-top toast-center">
                <div class="alert alert-success">
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

{{--        Main Content--}}
        <div id="addToCartApp" class="grid grid-cols-3 gap-10">
            @foreach($products as $product)
                <div class="card bg-base-100 w-96 shadow-sm">
                    <figure>
                        <img
                            src="https://img.daisyui.com/images/stock/photo-1606107557195-0e29a4b5b4aa.webp"
                            alt="Shoes" />
                    </figure>
                    <div class="card-body">
                        <h2 class="card-title">{{ $product->name }}</h2>
                        <p class="text-gray-500">{{ $product->description }}</p>
                        <p class="text-lg font-semibold">RM {{ $product->price }}</p>
                        <div class="card-actions justify-end">
                            <div class="tooltip">
                                <div class="tooltip-content">
                                    <div class="animate-bounce text-white -rotate-2 text-lg font-bold">Add to Cart</div>
                                </div>
{{--                                <form action="{{ route('cart.store', $product->id) }}" method="POST">--}}
{{--                                    @csrf--}}
                                    <button v-on:click="addToCart({{ $product->id }}, '{{ route('cart.store', ['product' => $product->id]) }}')" class="btn btn-primary">
                                        <svg class="w-6 h-6 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12.268 6A2 2 0 0 0 14 9h1v1a2 2 0 0 0 3.04 1.708l-.311 1.496a1 1 0 0 1-.979.796H8.605l.208 1H16a3 3 0 1 1-2.83 2h-2.34a3 3 0 1 1-4.009-1.76L4.686 5H4a1 1 0 0 1 0-2h1.5a1 1 0 0 1 .979.796L6.939 6h5.329Z"/>
                                            <path d="M18 4a1 1 0 1 0-2 0v2h-2a1 1 0 1 0 0 2h2v2a1 1 0 1 0 2 0V8h2a1 1 0 1 0 0-2h-2V4Z"/>
                                        </svg>
                                    </button>
{{--                                </form>--}}
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endsection

    @section('custom-js')
        <script>
            setTimeout(() => {
                document.getElementById('toast').style.display = 'none';
            }, 3000);
        </script>
        <script>
            const addToCartApp = Vue.createApp({
                methods: {
                    addToCart(productId, url) {
                        axios.post(url)
                            .then(res => {
                                store.cartCount = res.data.cartCount;
                                toastApp.showToast('Product added to cart!');
                            })
                            .catch(err => console.error(err));
                    }
                }
            }).mount('#addToCartApp');
        </script>
    @endsection
</x-layout>
