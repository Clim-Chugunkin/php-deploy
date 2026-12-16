<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <title>ожидание оплаты</title>
    <script>
        document.addEventListener('DOMContentLoaded',()=>{
            const statusText = document.getElementById('payment-status');
            statusUrl = "{{route('order.status',$order->id)}}";
            let attempts = 0;
            let maxAttempts = 15;
            statusText.textContent = 'ожидание оплаты';
            async function sendRequest(){
                attempts++;
                try{
                    const response = await fetch(statusUrl, {
                        headers: {'Accept': 'application/json'}
                    });

                    const data = await response.json();

                    if (data.payment_status === 'paid'){
                        statusText.textContent = 'Оплата подтверждена! Перенаправляем...';
                        // Перезагружаем страницу (контроллер сразу отдаст view('payment.confirmed'))
                        window.location.href="{{route('order.detailed',$order->id)}}"; 
                        return; // Останавливаем цикл
                    }
                    if (data.payment_status === 'rejected'){
                        statusText.textContent = 'Оплата не прошла! Попробуйте снова...';
                        const link = document.createElement('a');
                        link.href = "{{route('order.detailed',$order->id)}}";
                        link.textContent = 'Перейти к заказу';
                        link.className = 'garbidge';
                        document.getElementById('payment-block').append(link);
                        return;
                    }
                }catch(error){
                    console.log(error);
                    statusText.textContent = 'нет ответа от сервера';
                }
                if (attempts < maxAttempts){
                    setTimeout(sendRequest, 2000);
                }else{
                    statusText.textContent = 'оплата не поршла попробуйте позже';
                }
            }
            setTimeout(sendRequest,1000);
        });       
    </script>
  </head>
  <body>
    <div id="payment-block">
        <p id="payment-status"></p>
    </div>
  </body>
</html>