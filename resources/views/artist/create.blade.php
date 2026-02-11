<x-layout>
    <form class="auth-form" action="{{ route('artist.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        <h2 class="font-bold text-xl pb-5">Add New Artist</h2>
        <label for="name">Name:</label>
        <input type="text" name="name" id="name" required>
        <label for="genre">Genre:</label>
        <input type="text" name="genre" id="genre" required>
        <label for="bio">Bio:</label>
        <input type="text" name="bio" id="bio" required>
        <label for="profile_image">Profile Image:</label>
        <input type="file" name="profile_image" id="profile_image" required>
        <button class="primary-button" type="submit">Add Artist</button>
    </form>
</x-layout>