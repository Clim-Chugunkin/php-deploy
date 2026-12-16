
// document.addEventListener('DOMContentLoaded', () => {
//     document.querySelectorAll('.type-card').forEach(card => {
//         card.addEventListener('click', (e) => {
//             window.location.href = e.currentTarget.dataset.url;
//         });
//     });
// });
let toastTimer;
// Вспомогательная функция для показа тоста
function showCartToast(message = 'Товар добавлен в корзину') {
    let toast = document.getElementById('cart-toast');
    
    // Если блока тоста еще нет в HTML, создадим его автоматически
    if (!toast) {
        toast = document.createElement('div');
        toast.id = 'cart-toast';
        Object.assign(toast.style, {
            position: 'fixed',
            bottom: '20px',
            right: '20px',
            background: '#1e293b',
            color: '#fff',
            padding: '12px 20px',
            borderRadius: '8px',
            boxShadow: '0 4px 12px rgba(0,0,0,0.15)',
            zIndex: '9999',
            transition: 'opacity 0.3s ease',
            opacity: '0',
            pointerEvents: 'none'
        });
        document.body.appendChild(toast);
    }

    toast.textContent = message;
    toast.style.opacity = '1';

    // Сбрасываем старый таймер, если кликнули несколько раз подряд
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => {
        toast.style.opacity = '0';
    }, 3000);
}



document.querySelectorAll('.garbidge').forEach(card => {
    card.addEventListener('click', (e) => {
        const productId = card.dataset.id;
        const originalHTML = card.innerHTML;
        // Передаем для записи в корзину
        fetch(window.AppConfig.routes.cartAdd, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json', 
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ 
                product_id: productId
            }),
            credentials: 'include' 
        })
        .then(response => response.json())
        .then(data=>{
            const counter = document.getElementById('cart-counter');
            if (counter) {
                console.log(data.count);
                counter.textContent = data.count;
            }
            // 2. Показываем тост
            showCartToast('Часы добавлены в корзину ✓');

            // 3. Меняем кнопку и запускаем таймер на возврат
            card.textContent = 'В корзине ✓';
            card.classList.add('is-added'); // Можно стилизовать в CSS (например, зеленый фон)

            setTimeout(() => {
                card.textContent = originalHTML;
                card.classList.remove('is-added');
                card.dataset.loading = 'false';
            }, 2000);
        })
    });
});

document.addEventListener('DOMContentLoaded', function () {
    console.log('page showed');
    fetch(window.AppConfig.routes.cartCount, {
    method: 'GET',
    headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json',
    },
    credentials: 'include'
})
.then(response => response.json())
.then(data => {
    const counter = document.getElementById('cart-counter');
    if (counter) {
        counter.textContent = data.positions;
    }
})
.catch(error => console.error('Ошибка загрузки корзины:', error));
});  



//если кликнули по карте а не по кнопке то переходим по ссылке на карте
document.querySelectorAll('.card, .info, .img-watch, .type-card').forEach(card => {
    card.addEventListener('click', (e) => {

    if(! (e.target.classList.contains('garbidge'))){
        window.location.href = card.dataset.url;
    }
});
});