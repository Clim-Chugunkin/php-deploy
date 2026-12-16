@extends('app')
@section('content')
<div class="container">
            <h1 class="back-caption">{{$bannerWatch->model}}</h1>
            <div class="cover">
            <img src="{{$bannerWatch->image_url}}" class="img-watch" data-url="/watches/{{$bannerWatch->id}}" >
            <div class="info" data-id="{{$bannerWatch->id}}" data-url="/watches/{{$bannerWatch->id}}">
                <h1>{{$bannerWatch->brand}} <br> {{$bannerWatch->model}}</h1>
                <span></span>
                <div class="price">
                    <p>{{$bannerWatch->price}}</p>
                    <p>Р</p>
                </div>
                <div class="feature">
                    <div class="item">
                        <p>Механизм:</p>
                        <p>{{$bannerWatch->specs['mechanism']}}</p>
                    </div>
    
                    <div class="item">
                        <p>Стекло:</p>
                        <p>{{$bannerWatch->specs['glass']}}</p>
                    </div>
    
                    <div class="item">
                        <p>Материал:</p>
                        <p>{{$bannerWatch->specs['case_material']}}</p>
                    </div>
     
                    <div class="item">
                        <p>Запас хода:</p>
                        <p>{{$bannerWatch->specs['power_reserve']}}</p>
                    </div>
                </div>
                
                @if($bannerWatch->stock > 0)    
                    <button class="garbidge" data-id="{{ $bannerWatch->id }}">В корзину</button>
                @else
                    <button class="disabled-btn" disabled>Нет в наличии</button>
                @endif

            </div>
            </div>
        </div>
        <h1 class="back-caption">Категории</h1>
        <div class="types">
            @foreach($types as $type)
                <div class="type-card" data-url="/watches/sorted/types/{{$type->slug}}">
                    <img src="{{ $type->image_url}}" class="type-img">
                    <p>{{$type->type}}</p>
                </div>
            @endforeach
    
        </div>
        
        <h1 class="back-caption">Популярные</h1>
        <div class="catalog-content">
        <div class="cards">
            @foreach($featuredWatches as $watch)
                    <div class="card" data-id="{{$watch->watch->id}}" data-url="/watches/{{$watch->watch->id}}">
                        <img src="{{$watch->watch->image_url}}">
                        <h1>{{$watch->watch->model}}</h1>
                        <div class="price">
                            <p>{{$watch->watch->price}}</p>
                            <p>Р</p>
                        </div>
                        @if($watch->watch->stock > 0)    
                            <button class="garbidge" data-id="{{ $watch->watch->id }}">В корзину</button>
                        @else
                            <button class="disabled-btn" disabled>Нет в наличии</button>
                        @endif    
                    </div>        
            @endforeach
        </div>

        </div>
        <div class="advants">
            <div class="advant">
                <h1>14</h1>
                <p>Возврат без причины в течение 14 дней</p>
            </div>

            <div class="advant">
                <h1>1</h1>
                <p>1 год гарантии и сервисной поддержки</p>
            </div>

            <div class="advant">
                <h1>РСТ</h1>
                <p>Вся часы полностью сертифицированы</p>
            </div>
        </div>
</div>
@endsection('content')