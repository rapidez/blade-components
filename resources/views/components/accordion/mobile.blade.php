{{--
This mobile version only collapses on mobile, on desktop (md) it's always open.
It uses the native `<details>` & `<summary>` elements, so it can be opened and closed with the keyboard.

Native `<details>` attributes are passed through, for example:
- `name`   Give accordions the same name to only have one open at a time
- `open`   Open the accordion initially on mobile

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
@slots(['label', 'content'])

<details
    {{ $attributes->twMerge('group/details details-content:h-0 details-content:overflow-clip details-content:transition-[height,content-visibility] supports-[transition:discrete]:details-content:transition-discrete details-content:duration-200 open:details-content:h-auto md:details-content:h-auto md:details-content:[content-visibility:visible]') }}
>
    <summary {{ $label->attributes->twMerge('flex items-center gap-2 justify-between cursor-pointer list-none [&::-webkit-details-marker]:hidden md:cursor-auto md:pointer-events-none') }}>
        {{ $label }}
    </summary>
    <div {{ $content->attributes }}>
        {{ $content }}
    </div>
</details>
