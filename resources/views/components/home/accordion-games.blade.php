<div class="container-fluid py-5 text-white">
    <ul class="nav nav-tabs list-text" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active text-white " data-bs-toggle="tab" data-bs-target="#tab-game" type="button" style="background: linear-gradient( to bottom, rgba(42,71,94,1.0) 5%, rgba(42,71,94,0.0) 70%);"
                role="tab">Novità popolari</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link " data-bs-toggle="tab" type="button" role="tab" style="  color: #2A475E !important;">I più venduti</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="tab" type="button" role="tab"style="  color: #2A475E !important;">Popolari in arrivo</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="tab" type="button" role="tab"style="  color: #2A475E !important;">Offerte speciali</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="tab" type="button" role="tab"style="  color: #2A475E !important;">Gratuiti di tendenza</button>
        </li>
    </ul>
    <div class="tab-content" id="tab-game" style="background: linear-gradient( to bottom, rgba(42,71,94,1.0) 5%, rgba(42,71,94,0.0) 70%);">
        <div class="tab-pane fade show active mb-2" id="home-tab-pane" role="tabpanel"></div>
        <div class="row">
            <div class="col-12">
                @foreach ($games as $game)
                    <a href="{{route('show',$game->id)}}" class="d-flex mb-2 accordion-card text-decoration-none ">
                        <img src="{{ $game->background_image }}" alt="" class="me-2"
                            style="min-width:200px; height:auto; ">
                        <div class="d-flex flex-column gap-1 align-items-start text-custom-accordion">
                            <h6 class="text-truncate mb-0 text-white opacity-75">{{ $game->name }}</h6>
                            <span class="d-flex">
                                @foreach ($game->genres as $genres)
                                    <h6 class=" m-0 text-custom-accordion opacity-25 me-1 ">{{ $genres->name }}</h6>
                                @endforeach
                            </span>
                            <h6 class=" m-0 text-custom-accordion opacity-25">Rating: {{ $game->rating }}</h6>
                            @foreach ($game->platforms as $platforms)
                                <span class="d-flex flex-nowrap ">
                                    @if ($platforms->platform->name == 'PC')
                                        <i class="fa-brands fa-windows opacity-25 "></i>
                                    @endif
                                    @if ($platforms->platform->name == 'Xbox One')
                                        <i class="fa-brands fa-xbox opacity-25"></i>
                                    @endif
                                    @if ($platforms->platform->name == 'PlayStation 5')
                                        <i class="fa-brands fa-playstation opacity-25"></i>
                                    @endif
                            @endforeach
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>

