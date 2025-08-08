<x-layouts.main-layout>
    <div class="container py-5 ">
        <div class="row">
            <x-home.search-bar />
        </div>
        <div class="row">
            <div class="col-10 ms-auto">
                <p class="text-white fs-3">{{$game->name}}</p>

                <x-games.carousel-game :game="$game"/>
            </div>
        </div>
        

        

    </div>
</x-layouts.main-layout>
