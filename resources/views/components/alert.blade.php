@props(['type' => 'info'])

@php
$classes = match ($type) {
    'success' => 'border-green-200 bg-green-50 text-green-800',
    'error' => 'border-red-200 bg-red-50 text-red-800',
    'warning' => 'border-yellow-200 bg-yellow-50 text-yellow-800',
    default => 'border-blue-200 bg-blue-50 text-blue-800',
};

$role = $type === 'error' ? 'alert' : 'status';
@endphp

<div role="{{ $role }}" {{ $attributes->merge(['class' => "rounded-md border px-4 py-3 text-sm {$classes}"]) }}>
    {{ $slot }}
</div>
