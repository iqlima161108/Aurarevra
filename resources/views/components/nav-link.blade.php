@props(['active'])

<a {{ $attributes->merge([
    'class' => ($active ?? false)
        ? 'nav-link active'
        : 'nav-link'
]) }}>
    {{ $slot }}
</a>