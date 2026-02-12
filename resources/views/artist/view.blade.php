<x-layout>
    <h2>{{$artist->name}}</h2>
    <p>{{$artist->bio}}</p>

    <form action="{{ route('artist.delete',$artist) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit">Delete</button>
    </form>
</x-layout>