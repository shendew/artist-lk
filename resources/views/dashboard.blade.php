<x-layout>
    <div class="dashboard-container h-screen ">
       <form action="" method="get">
        <input type="text" name="search" id="search" placeholder="Search artists..." class="border border-gray-300 rounded px-4 py-2 mb-4 w-full">
        </form> 
        {{-- <div class=" flex flex-row gap-4 bg-red-200 justify-start flex-wrap"> --}}
        <div class="grid grid-cols-5 gap-4 justify-start flex-wrap mt-5">
            @foreach ($artists as $artist)
            <x-artist_card class="artist-card">
                <h3>{{ $artist['name'] }}</h3>
                <p>{{ $artist['genre'] }}</p>
                <img src="{{ Storage::url($artist->image_url) }}" alt="" class="w-full object-cover">
            </x-artist_card>
            
            @endforeach
        </div>
    </div>

    <a href="{{ route('artist.create') }}">+</a>

</x-layout>