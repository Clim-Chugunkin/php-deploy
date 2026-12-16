<!DOCTYPE html>
<html>
    <head>
        <title>@yield('title')</title>
        <link rel="stylesheet" href="{{ asset('css/style.css') }}">
        <meta name="viewport" content="width=device-width, initial-scale=1">
    </head>
<body>
    <div class="header">
        <header class="nav-bar centered">     
                <div class="logo clickable" data-url="{{route('home')}}">
                    <h1>{{config('app.name')}}</h1>
                    <p>твой стиль.твое время</p>
                </div>
                <div class="find">
                    <input type="text" placeholder="Найти марку часов..." class="search-input">
                    <img src="{{ asset('images/find.jpeg') }}" width="36px" class="catalog-nav__find">
                </div>

                <div class="header-login">
                    <div class="icon-card {{ request()->routeIs('user.orders') ? 'active' : '' }}"  data-url="{{ route('user.orders')}}">
                        <img src="{{asset('images/orders.jpeg')}}">
                        <p>Заказы</p>                
                    </div>

                    <div class="icon-card {{ request()->routeIs('curt') ? 'active' : '' }}" data-url="{{ route('curt') }}">
                        <img src="{{asset('images/cart.jpeg')}}">
                        <p>Корзина</p>
                        <p id="cart-counter" class="cart-counter"></p>                
                    </div>

                    <div class="icon-card {{ request()->routeIs('user') ? 'active' : '' }}" data-url="{{route('user')}}">
                        <img src="{{asset('images/prof.jpeg')}}">
                        <p>Профиль</p>                
                    </div>

                </div>
                <button class="menu-toggle" id="toggle-menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
        </header>
    </div>
        <div class="content">
            <div class="centered"> 
                @yield('content')
            </div>
        </div>

<div class="footer">
<div class="footer-content centered">
            <div class="footer-container-main">
            <div class="footer-column">
                <h2>Каталог</h2>
                <ul>
                    @foreach($types as $type)        
                    <li><a href="{{route('watch.sorted',$type->slug)}}">{{$type->type}}</a></li>
                    @endforeach
                </ul>
            </div>

            <div class="footer-column">
                <h2>Покупателям</h2>
                   <ul>
                        <li><a href="{{route('delivery')}}">Доставка и оплата</a></li>
                        <li><a href="{{route('warranty')}}">Гарантия и возврат</a></li>
                        <li><a href="{{route('contacts')}}">Контакты и реквизиты</a></li>
                        <li><a href="{{route('offer')}}">Публичная оферта</a></li>
                        <li><a href="{{route('pdh')}}">Политика обработки персональных данных</a></li>
                    </ul> 
            </div>

            <div class="footer-column footer-column-right">
                <h2>Связь и платёжные системы</h2>
                    <ul>
                        <li>{{ config('shop.work_hours') }}</li>
                        <li><a href="tel:{{ config('shop.phone_raw') }}">{{config('shop.phone')}}</a></li>
                        <li><a href="mailto:{{ config('shop.email') }}">{{config('shop.email')}}</a></li>
                    </ul>
                    <div class="pay-systems">
                        <div class="pay-system">
                            <img src="{{asset('images/mir-pay.jpeg')}}">
                        </div>

                        <div class="pay-system">
                            <img src="{{asset('images/sbp-pay.png')}}" >
                        </div>
                    </div>
            </div>
            </div>
            

            <hr class="footer-line">
            <div class="footer-container-inn">
                <div class="footer-info-left"> 
                    <p>© 2026 Tookky.ru. Все права защищены.</p>
                    <p class="footer-info">Информация на сайте не является публичной офертой (ст. 437 ГК РФ). Сайт использует файлы cookie для корректной работы и улучшения сервиса.</p>
                </div>

                <div class="footer-info-right">
                    <p>{{config('shop.legal_name')}}</p>
                    <p>ИНН:{{config('shop.inn')}}</p>
                    <p> ОГРНИП:{{config('shop.ogrnip')}}</p>  
                </div>
            </div>
        </div>
</div>

    



       
<body>
<script>
    // Создаем глобальный объект для конфигураций сайта
    window.AppConfig = {
        routes: {
            cartAdd: "{{ route('api.cart.add') }}",
            cartCount: "{{ route('api.cart.count') }}"
        }
    };
    document.querySelectorAll('.icon-card, .clickable').forEach(card =>{
        card.addEventListener('click', (e) => {
            if (!(e.target.classList.contains('btn')) && 
                    (!(e.target.classList.contains('toggle-featured')))) {
                window.location.href = card.dataset.url;    
            }
            
        });  
    });   
</script>
<script src="{{ asset('js/cart.js') }}"></script>   
</html>        