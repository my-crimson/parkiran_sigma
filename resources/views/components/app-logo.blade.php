@props([
    'sidebar' => false,
])

@if($sidebar)
    <flux:sidebar.brand name="Parkiran Sigma" {{ $attributes }}>
        <x-slot name="logo" class="flex aspect-square size-8 items-center justify-center rounded-md bg-gradient-to-br from-blue-600 to-blue-700 text-white shadow-lg">
            <svg class="size-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <!-- Parking spaces -->
                <rect x="3" y="4" width="18" height="16" rx="1" ry="1" stroke="currentColor" fill="none"/>
                <!-- Top parking space -->
                <rect x="5" y="6" width="5" height="6" fill="currentColor" rx="0.5"/>
                <!-- Middle left parking space -->
                <rect x="5" y="13" width="5" height="6" fill="currentColor" opacity="0.6" rx="0.5"/>
                <!-- Middle right parking space -->
                <rect x="14" y="13" width="5" height="6" fill="currentColor" opacity="0.6" rx="0.5"/>
                <!-- Top right parking space (car) -->
                <circle cx="17" cy="9" r="2.5" fill="currentColor"/>
                <path d="M 15.5 11 L 18.5 11" stroke="currentColor" stroke-width="0.8"/>
            </svg>
        </x-slot>
    </flux:sidebar.brand>
@else
    <flux:brand name="Parkiran Sigma" {{ $attributes }}>
        <x-slot name="logo" class="flex aspect-square size-8 items-center justify-center rounded-md bg-gradient-to-br from-blue-600 to-blue-700 text-white shadow-lg">
            <svg class="size-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <!-- Parking spaces -->
                <rect x="3" y="4" width="18" height="16" rx="1" ry="1" stroke="currentColor" fill="none"/>
                <!-- Top parking space -->
                <rect x="5" y="6" width="5" height="6" fill="currentColor" rx="0.5"/>
                <!-- Middle left parking space -->
                <rect x="5" y="13" width="5" height="6" fill="currentColor" opacity="0.6" rx="0.5"/>
                <!-- Middle right parking space -->
                <rect x="14" y="13" width="5" height="6" fill="currentColor" opacity="0.6" rx="0.5"/>
                <!-- Top right parking space (car) -->
                <circle cx="17" cy="9" r="2.5" fill="currentColor"/>
                <path d="M 15.5 11 L 18.5 11" stroke="currentColor" stroke-width="0.8"/>
            </svg>
        </x-slot>
    </flux:brand>
@endif
