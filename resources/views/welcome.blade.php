<x-layout>
    <h2 class="text-4xl font-bold text-start">Welcome to Artist LK</h2>
    <div class="h-150 mb-10">
        <p class="text-lg text-gray-600 mt-4 mb-1">Discover and connect with talented artists from Sri Lanka. Explore a diverse range of art styles and find your next favorite artist today!</p>
        <img class="w-full h-150 object-cover" src="https://images.unsplash.com/photo-1575285113814-f770cb8c796e?fm=jpg&q=60&w=3000&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8bXVzaWMlMjBhcnRpc3R8ZW58MHx8MHx8fDA%3D" />
    </div>
    <div class="flex space-x-4 justify-end">
        <a href="{{route('show.register')}}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Register</a>
        <a href="{{route('show.login')}}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">Login</a>
    </div>
</x-layout>