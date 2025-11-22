@extends('layouts.app')

@section('title', 'User List')

@section('content')
    <h2>User List Page</h2>
    <x-alert type="success" message="User list loaded successfully!"></x-alert>

    <div id="overHeadCon">
        @each('partials.user-row', $users, 'user', 'partials.no-users')

        @if ($users->isNotEmpty())
        <p>
            Total users displayed: <strong>{{ $users->count() }}</strong>
        </p>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        console.log('User list page loaded successfully.');
        document.addEventListener('DOMContentLoaded', () => {
            alert('Script pushed from users/index.blade.php is now executing!');
        });
    </script>
@endpush