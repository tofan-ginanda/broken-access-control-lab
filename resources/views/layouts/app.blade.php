<x-app-layout :title="$title ?? 'Dashboard'" :breadcrumbs="$breadcrumbs ?? []">
    {{ $slot ?? '' }}
</x-app-layout>
