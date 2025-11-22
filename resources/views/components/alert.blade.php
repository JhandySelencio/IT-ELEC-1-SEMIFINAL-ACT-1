<div {{ $attributes->merge(['class' => 'alert alert-' . $type]) }} role="alert">
    @if ($message)
        <p><strong>{{ ucfirst($type) }}:</strong> {{ $message }}</p>
    @endif

    {{ $slot }}
</div>