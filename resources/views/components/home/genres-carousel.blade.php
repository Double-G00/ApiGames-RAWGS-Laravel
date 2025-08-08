<div>
  <p class="text-white">SFOGLIA PER CATEGORIA</p>
  <div id="carouselExampleIndicators" class="carousel slide" data-bs-wrap="true">
    <div class="carousel-indicators m-0 ">
      <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active rounded-2 " aria-current="true" aria-label="Slide 1"></button>
      <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
      <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
      <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="3" aria-label="Slide 3"></button>
      <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="4" aria-label="Slide 3"></button>
    </div>
     <div class="carousel-inner">
              @foreach (collect($genres)->chunk(4) as $chunkIndex => $gameChunk)
                  <div class="carousel-item @if ($chunkIndex == 0) active @endif">
                      <div class="row ">
                          @foreach ($gameChunk as $game)
                              <div class="col-3 p-1">
                                  <div class="carousel-card rounded-3 d-flex justify-content-center align-items-center"
                                      style="background-image: url({{ $game->image_background }})">
                                      <div class="backdrop-card">
                                      
                                      </div>
                                      <h3 class="badge badge-card text-black bg-white text-uppercase p-2 px-3">{{ $game->name }}</h3>
                                  </div>
                              </div>
                          @endforeach
                      </div>
                  </div>
              @endforeach
   
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>
</div>
