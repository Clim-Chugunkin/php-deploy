@extends('app')
@section('title', 'Заказы')

@section('content')
<h1 class="title-caption">Заказы</h1>
@if($orders->isEmpty())
        <h1>No Orders</h1>
    @else
        @foreach($orders as $order)
            <div class="order-card" data-url="{{route('order.detailed',$order->id)}}">
                <div class="left-side" >
                    <p>Заказ № {{$order->id}}</p>
                    <p>{{$order->created_at->format('d.m.Y')}}</p>
                    <p>{{$order->status->label()}}/{{$order->payment_status->label()}}</p>
                </div>
                
                <div class="right-side">
                    @foreach($order->items as $item)
                        <img src="{{$item->watch->image_url}}" >
                    @endforeach
                    <p>{{$order->total}}</p>
                </div>
            </div>

        @endforeach


    @endif
<script>
            document.querySelectorAll('.order-card').forEach(card=>{
              card.addEventListener('click',(e)=>{
                if (!(e.target.classList.contains('btn'))) {
                window.location.href = card.dataset.url;    
                }
              });
            });
</script>
@endsection('content')