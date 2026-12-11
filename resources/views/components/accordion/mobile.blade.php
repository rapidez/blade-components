{{--
This mobile version only collapses on mobile, on desktop (md) it's always open.
It uses the native `<details>` & `<summary>` elements, so it can be opened and closed with the keyboard.

## Properties
- `name`     Give accordions the same name to only have one open at a time
- `opened`   Open the accordion initially on mobile

## Example
```
<x-rapidez::accordion.mobile>
    <x-slot:label>
        Title
        <x-heroicon-o-chevron-down class="size-5 group-open/details:rotate-180 md:hidden" />
    </x-slot:label>
    <x-slot:content>
        Content
    </x-slot:content>
</x-rapidez::accordion.mobile>
```
--}}
@props(['name' => null, 'opened' => false])
@slots(['label', 'content'])

<details
    @if ($name) name="{{ $name }}" @endif
    @if ($opened) open @endif
    {{ $attributes->twMerge('group/details details-content:h-0 details-content:overflow-clip details-content:transition-[height,content-visibility] supports-[transition:discrete]:details-content:transition-discrete details-content:duration-200 open:details-content:h-auto md:details-content:h-auto md:details-content:[content-visibility:visible]') }}
>
    <summary {{ $label->attributes->twMerge('flex items-center gap-2 justify-between cursor-pointer list-none [&::-webkit-details-marker]:hidden md:cursor-auto md:pointer-events-none') }}>
        {{ $label }}
    </summary>
    <div {{ $content->attributes }}>
        {{ $content }}
    </div>
</details>
