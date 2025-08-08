<x-layouts.main-layout>
    <div class="container py-5">
        <div class="row">
            <x-home.search-bar />

        </div>
        <div class="row">
            <x-home.side-bar />
            <div class="col-10">
                <p class="text-white">IN EVIDENZA E CONSIGLIATI</p>
                <x-home.first-carousel :games="$games" />
                <x-home.centered-banner />
                <x-home.genres-carousel :genres="$genres"/>
                <x-home.accordion-games :games="$games" :genres="$genres"/>
            </div>
        </div>
    </div>
</x-layouts.main-layout>