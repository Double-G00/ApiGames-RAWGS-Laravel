<div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel" data-bs-interval="2500" style="height: 50vh; overflow: hidden;">
  <div class="carousel-inner">
    @foreach ($games as $key => $game)
      <div class="carousel-item{{ $key == 0 ? ' active' : '' }} ">
        <a href="{{route('show',$game->id)}}" class="row text-decoration-none">
          <div id="first-carousel-image" class="col-8 p-0" style="background-image: url('{{ $game->background_image }}');">
          </div>
          <div class="position-relative col-4 bg-primary-dark p-0 d-flex flex-column justify-content-between" style="height: 50vh; overflow: hidden;">
            <p id="name-detail-game" class="p-0 ms-1 text-white mt-3 me-1 fs-4">{{$game->name }}</p>
            <div id="carousel-backdrop"></div>
            <div class="row miniature-screenshots-games m-0 p-0 g-5">
              <div class="col-5 p-0  m-0">
                <img class="img-fluid "src="{{$game->short_screenshots[1]->image}} "style="width: 100%; height: 80px; object-fit: cover;"  alt="">
              </div>
              <div class="col-5 p-0 ms-2 m-0">
                <img class="img-fluid " src="{{$game->short_screenshots[2]->image}}"style="width: 100%; height: 80px; object-fit: cover;" alt="">
              </div>
              <div class="col-5 p-0  m-0">
                <img class="img-fluid " src="{{$game->short_screenshots[3]->image}}"style="width: 100%; height: 80px; object-fit: cover;" alt="">
              </div>
              <div class="col-5 p-0 ms-2 m-0">
                <img class="img-fluid " src="{{$game->short_screenshots[4]->image}}"style="width: 100%; height: 80px; object-fit: cover;" alt="">
              </div>
              <div class="col-12 m-0 p-0" >
                <p id="available-tag" class="text-white p-0 mb-0 mt-1 me-1 ms-1 fs-3">Disponibile ora</p>
                <span class="ms-1 badge badge-available-tag bg-secondary rounded-0 "><p class="p-0 m-0">il più venduto</p></span>
                
              </div>
            </div>
          </div>
        </a>
      </div>
    @endforeach
  </div>
   <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next " style="width:50px" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
    <span class="carousel-control-next-icon " aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
