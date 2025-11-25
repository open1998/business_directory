<x-guest-layout>

    <div class="w-full max-w-md bg-white p-6 rounded-2xl shadow-xl">

        <h2 class="text-xl font-semibold text-gray-800 text-center mb-6">
            Login
        </h2>
        
        @if(session('success'))
    <div class="w-full border rounded-xl px-4 py-2 bg-green-100 text-green-700  border-green-300 ">
        {{ session('success') }}
    </div>
        @endif
    

        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <div class="mb-4">
                <label class="block mb-1 font-medium text-gray-700">Email</label>
                <input type="email"name="email" class="w-full border rounded-xl px-4 py-2 "placeholder="Enter your email" required>
            </div>

           
            <div class="mb-4">
                <label class="block mb-1 font-medium text-gray-700">Password</label>
                <input type="password" name="password" class="w-full border rounded-xl px-4 py-2 "placeholder="Enter your password" required >
            </div>

            <button 
                type="submit"
                class="w-full bg-blue-600 text-white py-2 rounded-xl hover:bg-blue-700">
                Login
            </button>

            <a 
                href="{{ route('register') }}"
                class="block w-full text-center mt-3 border border-gray-400 py-2 rounded-xl hover:bg-gray-100 transition">
                Create New Account
            </a>

        </form>
    </div>

</x-guest-layout>
