<x-app-layout>



    <div class="max-w-3xl mx-auto mt-16 bg-white shadow-md rounded-lg p-6">
        <h1 class="text-2xl font-bold mb-4">Hi {{ auth()->user()->name }} Welcome to Your Dashboard</h1>

        <p class="text-gray-700 mb-6">
            You are logged in successfully.  
            
        </p>

        
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button 
                type="submit"
                class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700"
            >
                Logout
            </button>
        </form>
    </div>

</body>
</html>



</x-app-layout>