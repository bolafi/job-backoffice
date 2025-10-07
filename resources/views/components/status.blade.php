@php
    if ($jobApplication == 'accepted') {
        $classes = 'text-green-600';
    } elseif ($jobApplication == 'rejected') {
        $classes = 'text-red-600';
    } else {
        $classes = 'text-purple-800';
    }
@endphp

<span class="px-6 py-4 {{ $classes }}">
    {{ $slot }}
</span>