@extends ('app')
@section('title','Контакты')
@section('content')
<div class="info-container">
    <section>
    <h1 class="requisites-heading">Реквизиты Продавца</h1>
            <ul class="requisites-list">
                <li><strong>Продавец:</strong> Индивидуальный предприниматель [{{$shop['legal_name']}}]</li>
                <li><strong>ИНН:</strong> [{{$shop['inn']}}]</li>
                <li><strong>ОГРНИП:</strong> [{{$shop['ogrnip']}}]</li>
                <li><strong>Расчётный счёт:</strong> [{{$shop['rs']}}]</li>
                <li><strong>Банк:</strong> [{{$shop['bank']}}]</li>
                <li><strong>БИК:</strong> [{{$shop['bik']}}]</li>
                <li><strong>Корр. счёт:</strong> [{{$shop['corr']}}]</li>
                <li><strong>Юридический адрес:</strong> [{{$shop['address']}}]</li>
                <li><strong>E-mail:</strong> <a href="mailto:{{$shop['email']}}">{{$shop['email']}}</a></li>
                <li><strong>Телефон:</strong> [{{$shop['phone']}}]</li>
            </ul>
    </section>
</div>
@endsection('content')