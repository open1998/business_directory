<x-layout>
    <div class="p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-2">Welcome</h1>

        <p class="text-gray-600 mb-4">
            You are logged in successfully.
        </p>

        <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">Logout</button>
                    </form>
    </div>
</x-layout>


