<!DOCTYPE html>
<html>
    <head>
      <title>@yield('title')</title>
      <meta charset="UTF-8">
      <link rel="stylesheet" href="{{ asset('css/style.css') }}">
      <meta name="viewport" content="width=device-width, initial-scale=1">
    </head>
<body>
   <nav class="admin-panel"> 
        <ul class="admin-menu centered">
            <li>
            <a href="{{ route('home') }}">Сайт</a>        
            </li>
            
            <li>
                <a href="{{ route('admin.orders') }}" class="{{ request()->routeIs('admin.orders') ? 'active' : '' }}">Заказы</a> 
            </li>
            <li>
                <a href="{{ route('mainAdminPage') }}" class="{{ request()->routeIs('mainAdminPage') ? 'active' : '' }}">Товары</a>
            </li>
            <li>
                <a href="{{ route('createForm') }}" class="{{ request()->routeIs('createForm') ? 'active' : '' }}">Добавить товар</a>
            </li>
            <li>
                <a href="{{ route('getAllTypes') }}" class="{{ request()->routeIs('getAllTypes') ? 'active' : '' }}">Категории</a>
            </li>
            <li>
                <a href="{{ route('createFormType') }}" class="{{ request()->routeIs('createFormType') ? 'active' : '' }}">Добавить категорию</a>
            </li>

        </ul>
    </nav>
    <div class="admin-content">
        <div class="admin-content-content centered">
            @yield('content')           
        </div>
    </div>
</body> 
</html>