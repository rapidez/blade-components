{{--
Examples:

1. Just a simple radio:
```
<x-rapidez::input.radio.base />
```
--}}
<input type="radio" {{ $attributes->twMerge('cursor-pointer border border-default size-5 text checked:border-transparent focus:outline-hidden focus:ring-emphasis focus:ring-offset-0 disabled:cursor-not-allowed aria-disabled:cursor-wait') }} />
