<x-layout>
    @section('title','My Orders')

    @section('heading')
        <h1 class="text-3xl font-bold">
            My Orders
        </h1>
    @endsection

    @section('content')
        @if(session("success"))
            <div id="toast" class="toast toast-top toast-center">
                <div class="alert alert-success">
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if(count($orders) < 1)
            <div class="hero bg-base-200 min-h-screen">
                <div class="hero-content text-center">
                    <div class="max-w-md">
                        <h1 class="text-5xl font-bold">No order record found!</h1>
                        <p class="py-6">
                            Place your order from your cart.
                        </p>
                        <a href="{{ route('cart.index') }}">
                            <button class="btn btn-primary">Go to Cart</button>
                        </a>
                    </div>
                </div>
            </div>
        @else
            @foreach($orders as $order)
                <div tabindex="0" class="collapse collapse-arrow bg-base-100 border-base-300 border-3 border-gray-300 mb-5 w-lg place-self-center">
                    <div class="collapse-title font-normal grid grid-cols-1 gap-4">
                        <div class="flex gap-2">
                            <p>Order Number :</p>
                            <p class="font-bold">******</p>
                        </div>
                        <div class="flex gap-2">
                            <p>Total Price :</p>
                            <p class="font-bold">RM {{ number_format($order->total_price, 2) }}</p>
                        </div>
                        <div class="flex gap-2">
                            <p class="place-self-center">Status : </p>
                            <form action="{{ route('order.updateStatus', $order) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="select font-bold" onchange="this.form.submit()">
                                    @foreach(['Pending', 'Completed', 'Cancelled'] as $status)
                                        <option value="{{ $status }}" {{ $order->status === $status ? 'disabled selected' : ''}}>
                                            {{ $status }}
                                        </option>
                                    @endforeach
                                </select>
                            </form>
                            @if($order->status === "Pending")
                                <div class="inline-grid *:[grid-area:1/1] place-self-center">
                                    <div class="status status-warning animate-ping status-xl"></div>
                                    <div class="status status-warning status-xl"></div>
                                </div>
                            @elseif($order->status === "Completed")
                                <div class="inline-grid *:[grid-area:1/1] place-self-center">
                                    <div class="status status-success animate-ping status-xl"></div>
                                    <div class="status status-success status-xl"></div>
                                </div>
                            @else
                                <div class="inline-grid *:[grid-area:1/1] place-self-center">
                                    <div class="status status-error animate-ping status-xl"></div>
                                    <div class="status status-error status-xl"></div>
                                </div>
                            @endif
                        </div>
                        <div class="flex gap-2">
                            <p>Order at :</p>
                            <p class="font-bold">{{ date_format($order->created_at, 'd-M-Y H:i') }}</p>
                        </div>
                    </div>
                    <div class="collapse-content text-sm">
                        <div class="overflow-x-auto">
                            <hr class="shadow-sm text-gray-300 m-2">
                            <table class="table">
                                <!-- head -->
                                <thead>
                                    <tr>
                                        <th>Product Name</th>
                                        <th>Price</th>
                                        <th>Quantity</th>
                                    </tr>
                                </thead>
                                <!-- body -->
                                <tbody>
                                    @foreach($order->items as $item)
                                        <tr class="hover:bg-base-300">
                                            <td>{{ $item->product->name }}</td>
                                            <td>RM {{ $item->price }}</td>
                                            <td>x{{ $item->quantity }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif
    @endsection

    @section('custom-js')
        <script>
            setTimeout(() => {
                document.getElementById('toast').style.display = 'none';
            }, 3000);
        </script>
    @endsection
</x-layout>
