@props([
    'title',
    'description',
])

{{-- Intestazione delle pagine di accesso: titolo da poster (Unbounded) e descrizione. --}}
<div class="flex w-full flex-col gap-2">
    <h1 class="font-display text-3xl leading-none font-extrabold text-white uppercase sm:text-4xl">{{ $title }}</h1>
    <p class="text-bone/60">{{ $description }}</p>
</div>
