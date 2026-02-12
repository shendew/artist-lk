@props(['image'])
<a {{ $attributes }}>
    <div class="artist-card h-55 shadow-md rounded-lg p-2  mb-4 bg-cover bg-center text-white flex flex-col justify-end items-start" style="background-image: url({{ $image }})">
        {{ $slot }}
    </div>
</a>