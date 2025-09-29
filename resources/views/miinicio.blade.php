@extends('layouts.base')

@section('principal')
    
    <div id="carouselExample" class="carousel slide">
    <div class="carousel-inner">
        <div class="carousel-item active">
        <img src="https://static.vecteezy.com/system/resources/previews/008/013/404/non_2x/technology-concept-for-web-banner-template-or-brochure-blue-colour-vector.jpg" class="d-block w-100" alt="...">
        </div>
        <div class="carousel-item">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTrgUmhwOKCn759L3uhjCASLf9wqnu4PdbToA&s" class="d-block w-100" alt="...">
        </div>
        <div class="carousel-item">
        <img src="https://static.vecteezy.com/system/resources/previews/000/677/302/non_2x/abstract-technology-banner-background.jpg" class="d-block w-100" alt="...">
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
    </div>

@endsection