@extends('layouts.app')

@section('title', $user->name . ' Profile')

@section('content')
    <h2>Detailed Profile: {{ $user->name }}</h2>

    <x-card>
        <x-slot name="header">
            Profile Details for {{ $user->name }}
        </x-slot>

        <div class="profileView">
            <p><strong>Email:</strong> {{ $user->email }}</p>

            @if ($user->active)
                <p id="isActive">User is currently <b>Active</b>.</p>
            @endif

            @unless ($user->active)
                <p id="isInactive">User is currently <b>Inactive</b></p>
            @endunless

            <p>
                <b>Dynamic Status:</b>
                @php
                    $componentType = $user->active ? 'alert' : 'button';
                @endphp
                <x-dynamic-component :component="$componentType" type="info">
                    {{ $user->name }} is {{ $user->active ? 'active' : 'inactive' }}.
                </x-dynamic-component>
            </p>

            @isset($user->bio)
                <p><strong>Bio:</strong> <em>{{ $user->bio }}</em></p>
            @else
                @empty($user->bio)
                    <p id="emptyBio">(Bio field is empty, please update.)</p>
                @endempty
            @endisset

        </div>

        <x-slot name="footer">
            <a href="{{ route('users.index') }}">
                <x-button>Back to List</x-button>
            </a>
        </x-slot>
    </x-card>

@endsection