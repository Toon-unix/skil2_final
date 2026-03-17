@props([
    'name' => 'default',
])
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 40 42" {{ $attributes }}>
    <!-- Simple tractor icon: body, cabin and wheels -->
    <rect x="2" y="16" width="22" height="10" rx="1.5" fill="currentColor" />
    <rect x="16" y="10" width="10" height="10" rx="1.2" fill="currentColor" opacity="0.95" />
    <rect x="20" y="18" width="14" height="6" rx="1" fill="currentColor" />

    <!-- Exhaust/hood -->
    <rect x="26" y="12" width="3" height="2.5" rx="0.5" fill="currentColor" />

    <!-- Wheels -->
    <circle cx="10" cy="30" r="6" fill="currentColor" />
    <circle cx="30" cy="30" r="8" fill="currentColor" />

    <!-- Wheel hubs (cutout look) -->
    <circle cx="10" cy="30" r="2.5" fill="#fff" />
    <circle cx="30" cy="30" r="3" fill="#fff" />
</svg>
