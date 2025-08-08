<div class="row" style="  background: linear-gradient(to right, rgba(0,0,0,0) 50%,rgba(0,0,0,0.4) 100%);">
    <div class="col-8 px-1 mb-1">

        <!-- CAROUSEL PRINCIPALE -->
        <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-interval="2500" data-bs-ride="carousel">
            <div class="carousel-inner">
                @foreach ($game->short_screenshots as $key => $screen)
                    <div class="carousel-item{{ $key == 0 ? ' active' : '' }}">
                        <img src="{{ $screen->image }}" class="d-block w-100" alt="...">
                    </div>
                @endforeach
            </div>
        </div>

        <!-- CAROUSEL MINIATURE -->
        <div id="carouselExampleIndicators" class="carousel slide carousel-fade mt-2" data-bs-ride="carousel"
            data-bs-interval="2500" data-bs-wrap="true">

            <!-- INDICATORI -->
            <div class="carousel-indicators m-0">
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active"
                    aria-current="true" aria-label="Slide 0"></button>
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" class="active"
                    aria-current="true" aria-label="Slide 1"></button>
            </div>

            <!-- SLIDES -->
            <div class="carousel-inner">
                @foreach (collect($game->short_screenshots)->chunk(5) as $key => $screenshot)
                    <div class="carousel-item{{ $key == 0 ? ' active' : '' }}">
                        <div class="row">
                            @foreach ($screenshot as $screen)
                                <div class="col-2 g-1">
                                    <div class="carousel-card-game">
                                        <img src="{{ $screen->image }}" class="img-fluid" alt="">
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- FRECCE DI NAVIGAZIONE -->
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators"
                data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>

            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators"
                data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>

        </div>

    </div>
    <div class="col-4 ">
        <div class="d-flex flex-column g-2 custom-text-highlights-game">
            <img src="{{ $screen->image }}" class="img-fluid mb-3" alt="{{ $game->name }}">
            <span class="d-flex align-items-center">
                <p class=" text-white-50 me-2 mb-0 text-uppercase">valutazioni recenti:</p>
                <p class="text-warning mb-0 me-2">Nella media</p>
                <p class=" text-white-50 mb-0">(2,792)</p>
            </span>
            <span class="d-flex align-items-center">
                <p class=" text-white-50 me-2 mb-0 text-uppercase">tutte le valutazioni</p>
                <p class="text-warning mb-0 me-2">Nella media</p>
                <p class=" text-white-50 mb-0">(393,268)</p>
            </span>
            <span class="d-flex align-items-center">
                <p class="text-white-50 text-uppercase  me-2 mb-0">data di rilascio:</p>
                <p class=" text-white-50 mb-0">{{ $game->released }}</p>
            </span>
            <p class="text-white-50 text-uppercase  me-2 mb-0">Classificato: {{ $game->esrb_rating->name }}</p>
            <p class="mb-0 text-white-50 mb-1 ">Etichette popolari definite dagli utenti per questo prodotto:</p>
            <div class="d-flex  flex-wrap " style=" height: auto; width: 200px;">
                @foreach ($game->tags as $tag)
                    <span class="badge rounded-1 badge-highlights-game p-1 px-1 me-1 mb-1">{{ $tag->name }}</span>
                @endforeach

            </div>
            <p class="mb-0 text-white-50 mb-1 ">Acquistabile su:</p>
            <div class="d-flex  flex-wrap " style="width: auto">
                @foreach ($game->stores as $stores)
                    <span class="badge rounded-1 badge-highlights-game p-1 px-1 me-1 mb-1">{{$stores->store->name }}</span>
                @endforeach

            </div>
        </div>

    </div>
</div>
