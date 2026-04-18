if (typeof APP_BASE_PATH === 'undefined') {
    var APP_BASE_PATH = (window.APP_CONFIG && window.APP_CONFIG.basePath) ? window.APP_CONFIG.basePath : '/homeplate';
}
if (typeof appPath === 'undefined') {
    var appPath = (path) => `${APP_BASE_PATH}${path.startsWith('/') ? path : '/' + path}`;
}

if (localStorage.getItem('showCartPopup') === 'true') {
    console.log('showing cart popup');
    toggleCartPopup();
    localStorage.removeItem('showCartPopup');
}

function toggleCartPopup() {

    const popup = document.querySelector('.cart-popup');
    console.log(popup)
    const overlay = document.querySelector('.cart-overlay');
    popup.classList.toggle('active');
    overlay.classList.toggle('active');
}

function addToCartBtn(mealId, deliverDate = null, deliverTime = null, event) {
    event.stopPropagation();
    bodyParams = new URLSearchParams({
        'add_to_cart': '1',
        'meal_id': mealId
    })
    if (deliverDate) {
        bodyParams.set('deliver_date', deliverDate);
    }
    if (deliverTime) {
        bodyParams.set('deliver_time', deliverTime);
    }
    fetch(appPath('/meals/explore/handleMealRequest.php'), {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: bodyParams.toString()
    })
        .then(response => response.json())
        .then(data => {
            if (!data.success) {
                console.error('Error: ' + data.message);
            }
            localStorage.setItem('showCartPopup', 'true');
            //  window.scrollTo({ top: 0, behavior: 'smooth' });
            location.reload()

        })
        .catch(error => {
            console.error('Error:', error);
        });
}
