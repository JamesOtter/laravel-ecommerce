<x-layout>
    @section('title','Register')

    @section('heading')
        <h1 class="text-3xl font-bold place-self-center">
            Register Account
        </h1>
    @endsection

    @section('content')
        <form action="{{ route('register') }}" method="POST" class="w-xs p-4 border border-3 border-gray-300 rounded-xl shadow-md place-self-center">
            @csrf

            <fieldset class="fieldset">
                <legend class="fieldset-legend">What is your name? *</legend>
                <input name="name" type="text" class="input" placeholder="Type here" required/>
            </fieldset>

            <fieldset class="fieldset">
                <legend class="fieldset-legend">Email *</legend>
                <label class="input validator">
                    <svg class="h-[1em] opacity-50" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <g
                            stroke-linejoin="round"
                            stroke-linecap="round"
                            stroke-width="2.5"
                            fill="none"
                            stroke="currentColor"
                        >
                            <rect width="20" height="16" x="2" y="4" rx="2"></rect>
                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                        </g>
                    </svg>
                    <input name="email" type="email" placeholder="example@example.com" required />
                </label>
                <div class="validator-hint hidden">Enter valid email address</div>
            </fieldset>

            <fieldset class="fieldset">
                <legend class="fieldset-legend">Password *</legend>
                <label class="input validator">
                    <svg class="h-[1em] opacity-50" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <g
                            stroke-linejoin="round"
                            stroke-linecap="round"
                            stroke-width="2.5"
                            fill="none"
                            stroke="currentColor"
                        >
                            <path
                                d="M2.586 17.414A2 2 0 0 0 2 18.828V21a1 1 0 0 0 1 1h3a1 1 0 0 0 1-1v-1a1 1 0 0 1 1-1h1a1 1 0 0 0 1-1v-1a1 1 0 0 1 1-1h.172a2 2 0 0 0 1.414-.586l.814-.814a6.5 6.5 0 1 0-4-4z"
                            ></path>
                            <circle cx="16.5" cy="7.5" r=".5" fill="currentColor"></circle>
                        </g>
                    </svg>
                    <input
                        name="password"
                        type="password"
                        required
                        placeholder="Password"
                        minlength="8"
                        pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
                        title="Must be more than 8 characters, including number, lowercase letter, uppercase letter"
                    />
                </label>
                <p class="validator-hint hidden">
                    Must be more than 8 characters, including
                    <br />At least one number <br />At least one lowercase letter <br />At least one uppercase letter
                </p>
            </fieldset>

            <div class="place-self-center">
                <button class="mt-3 btn btn-primary">
                    Register
                </button>
            </div>
        </form>
    @endsection

    @section('custom-js')
    @endsection
</x-layout>
