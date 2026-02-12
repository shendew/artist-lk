<x-layout>
    <div class="dashboard-container">
       <form action="" method="get">
        <input type="text" name="search" id="search" placeholder="Search artists..." class="border border-gray-300 rounded px-4 py-2 mb-4 w-full">
        </form> 
        {{-- <div class=" flex flex-row gap-4 bg-red-200 justify-start flex-wrap"> --}}
        <div class="grid grid-cols-5 gap-4 justify-start flex-wrap mt-5">
            @foreach ($artists as $artist)
            <x-artist_card class="artist-card" image="{{ Storage::url($artist->image_url) }}" href="{{ route('artist.show',$artist->id) }}">
                <h3 class="font-bold text-sm">{{ $artist['name'] }}</h3>
                <p class="text-xs">{{ $artist['genre'] }}</p>
                {{-- <img src="{{ Storage::url($artist->image_url) }}" alt="" class="w-full object-cover"> --}}
            </x-artist_card>    
            @endforeach

        </div>
                    {{ $artists->links() }}

        @if($artists->isEmpty())
            <p>No artist at this moment</p>
        @endif
    </div>

    <div class="fixed right-5 bottom-5 z-10 rounded-full bg-red-500 p-1">
        <a href="{{ route('artist.create') }}" class="">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="white">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
        </a>
    </div>

</x-layout>