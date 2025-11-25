<x-guest-layout>

    <div class="w-full max-w-md bg-white p-6 rounded-2xl shadow-xl">

        <h2 class="text-xl font-semibold text-gray-800 text-center mb-6">
            Create Your Account
        </h2>

        <form method="POST" action="{{ route('register.post') }}">
            @csrf

            <div class="mb-4">
                <label for="name" class="block mb-1 font-medium text-gray-700">Name</label>
                <input type="text" id="name" name="name"class="w-full border rounded-xl px-4 py-2 "placeholder="Enter your name"required>
            </div>

          
            <div class="mb-4">
                <label for="email" class="block mb-1 font-medium text-gray-700">Email Address</label>
                <input type="email" id="email"  name="email"class="w-full border rounded-xl px-4 py-2 "placeholder="Enter your email"required>
            </div>

           
            <div class="mb-4">
                <label for="password" class="block mb-1 font-medium text-gray-700">Password</label>
                <input type="password" id="password"  name="password" class="w-full border rounded-xl px-4 py-2 "placeholder="Create a password"required >
            </div>

         
            <div class="mb-4">
                <label for="password_confirmation" class="block mb-1 font-medium text-gray-700">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation"class="w-full border rounded-xl px-4 py-2 "placeholder="Re-enter password"required>
            </div>

            <button 
                type="submit" class="w-full bg-blue-600 text-white py-2 rounded-xl hover:bg-blue-700">
                Register
            </button>

           
            <a 
                href="{{ route('login') }}"
                class="block w-full text-center mt-3 border border-gray-400 py-2 rounded-xl hover:bg-gray-100 ">
                Already have an account? Login
            </a>

        </form>

    </div>

</x-guest-layout>
