<div class="userRowDisplay">
    @isset($loop)
        <p><strong>#{{ $loop->iteration }} (Index: {{ $loop->index }})</strong></p>
    @endisset

    <p><strong>Name:</strong> {{ $user->name }}</p>
    <p><strong>Email:</strong> {{ $user->email }}</p>

    @isset($user->bio)
        <p id="hasBio">Has bio: "{{ $user->bio }}"</p>
    @endisset

    @empty($user->bio)
        <p id="noBio">No bio yet.</p>
    @endempty

    <a href="{{ route('users.show', ['user' => $user->id]) }}">
        <x-button>View Profile</x-button>
    </a>
</div>