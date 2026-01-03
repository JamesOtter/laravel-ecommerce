<x-layout>
    @section('title','My Cart')

    @section('heading')
        <h1 class="text-3xl font-bold">
            My Cart
        </h1>
    @endsection

    @section('content')
        @if(count($cartItems) < 1)
            <div class="hero bg-base-200 min-h-screen">
                <div class="hero-content text-center">
                    <div class="max-w-md">
                        <h1 class="text-5xl font-bold">There is nothing in the cart!</h1>
                        <p class="py-6">
                            Add some products into your cart to place order.
                        </p>
                        <a href="{{ route('catalogue.index') }}">
                            <button class="btn btn-primary">Go to Catalogue</button>
                        </a>
                    </div>
                </div>
            </div>
        @else
            <div id="updateCartApp" class="grid grid-cols-3 gap-10">
                {{-- Products in cart --}}
                <div class="grid col-span-2 gap-10">
                    <ul v-for="item in cartItems" :key="item.id" class="list bg-base-100 rounded-box shadow-md">
{{--                        @foreach($cartItems as $item)--}}
                            <li class="list-row">
                                <div>
                                    <img class="w-50 h-35 rounded-box" src="https://img.daisyui.com/images/stock/photo-1606107557195-0e29a4b5b4aa.webp" alt="shoe"/>
                                </div>

                                <div>
                                    <h1 class="text-xl font-bold">@{{ item.product.name }}</h1>
                                    <div class="pt-2 text-xs uppercase font-semibold opacity-60">@{{ item.product.description }}</div>
                                    <div class="pt-8 text-lg font-semibold">RM @{{ (item.product.price * item.quantity).toFixed(2) }}</div>
                                </div>

{{--                                <form method="POST" action="{{ route('cart.increase', $item) }}">--}}
{{--                                    @csrf--}}
                                    <button
                                        v-on:click="increase(item)"
                                        class="btn btn-square btn-soft"
                                    >
                                        <svg class="w-6 h-6 text-gray-800" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7 7V5"/>
                                        </svg>
                                    </button>
{{--                                </form>--}}

                                <p class="pt-2 font-bold">
                                    @{{ item.quantity }}
                                </p>

{{--                                @if($item->quantity > 1)--}}
{{--                                    <form method="POST" action="{{ route('cart.decrease', $item) }}">--}}
{{--                                        @csrf--}}
                                        <button
                                            v-if="item.quantity > 1"
                                            v-on:click="decrease(item)"
                                            class="btn btn-square btn-soft"
                                        >
                                            <svg class="w-6 h-6 text-gray-800" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14"/>
                                            </svg>
                                        </button>
{{--                                    </form>--}}
{{--                                @else--}}
{{--                                    <form method="POST" action="{{ route('cart.destroy', $item) }}">--}}
{{--                                        @csrf--}}
{{--                                        @method('DELETE')--}}
                                        <button
                                            v-else
                                            v-on:click="deleteItem(item)"
                                            class="btn btn-square btn-soft"
                                        >
                                            <svg class="w-6 h-6 text-gray-800" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                                <path fill-rule="evenodd" d="M8.586 2.586A2 2 0 0 1 10 2h4a2 2 0 0 1 2 2v2h3a1 1 0 1 1 0 2v12a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V8a1 1 0 0 1 0-2h3V4a2 2 0 0 1 .586-1.414ZM10 6h4V4h-4v2Zm1 4a1 1 0 1 0-2 0v8a1 1 0 1 0 2 0v-8Zm4 0a1 1 0 1 0-2 0v8a1 1 0 1 0 2 0v-8Z" clip-rule="evenodd"/>
                                            </svg>
                                        </button>
{{--                                    </form>--}}
{{--                                @endif--}}
                            </li>
{{--                        @endforeach--}}
                    </ul>
                </div>

                {{-- Summary --}}
                <div>
                    <div class="sticky top-4 p-4 border-4 border-gray-200 rounded-2xl shadow-md">
                        <h1 class="text-2xl font-bold">Summary</h1>
                        <div class="py-5 flex justify-between font-semibold">
                            <p>SubTotal:</p>
                            <p>RM @{{ totalPrice.toFixed(2) }}</p>
                        </div>

                        <form action="{{ route('order.store') }}" method="POST">
                            @csrf
                            <div class="flex pb-2">
                                <button class="grow btn btn-primary rounded-2xl">Place Order</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    @endsection

    @section('custom-js')
        <script>
            const updateCartApp = Vue.createApp({
                data() {
                    return{
                        cartItems: [],
                        totalPrice: 0,
                    };
                },
                methods: {
                    increase(item) {
                        axios.post(`/eCommerce/public/cart/${item.id}/increase`)
                            .then(res => this.syncCart(res))
                            .catch(err => console.error(err));
                    },
                    decrease(item) {
                        axios.post(`/eCommerce/public/cart/${item.id}/decrease`)
                            .then(res => this.syncCart(res))
                            .catch(err => console.error(err));
                    },
                    deleteItem(item) {
                        axios.delete(`/eCommerce/public/cart/${item.id}`)
                            .then(res => this.syncCart(res))
                            .catch(err => console.error(err));
                    },
                    syncCart(res) {
                        this.cartItems = res.data.items;
                        this.totalPrice = res.data.totalPrice;
                        store.cartCount = res.data.cartCount;
                    }
                },
                mounted(){
                    axios.get('cart/list')
                        .then(res => {
                            this.cartItems = res.data.items;
                            this.totalPrice = res.data.totalPrice;
                        });
                }
            }).mount('#updateCartApp');
        </script>
    @endsection
</x-layout>
