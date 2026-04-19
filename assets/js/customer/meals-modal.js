var APP_BASE_PATH = (window.APP_CONFIG && window.APP_CONFIG.basePath) ? window.APP_CONFIG.basePath : '/homeplate';
var appPath = (path) => `${APP_BASE_PATH}${path.startsWith('/') ? path : '/' + path}`;

let currentMealAvailableDays = '1111111';

function hideAddToCartBtn() {
    const addToCartBtn = document.querySelector('#modalAddToCartBtn');
    if (addToCartBtn) {
        addToCartBtn.style.display = 'none';
    }
}

function normalizeAvailableDays(bits) {
    const s = (bits || '1111111').toString();
    return (s + '1111111').slice(0, 7);
}

/** @param {string} isoDate YYYY-MM-DD */
function isDateAvailableForMeal(isoDate, daysBits) {
    const bits = daysBits || currentMealAvailableDays;
    const d = new Date(`${isoDate}T12:00:00`);
    if (Number.isNaN(d.getTime())) {
        return false;
    }
    const jsDay = d.getDay();
    const phpN = jsDay === 0 ? 7 : jsDay;
    const idx = phpN - 1;
    return bits[idx] === '1';
}

function getModalDeliverDate() {
    return document.getElementById('modalDeliverDate')?.value || '';
}

function getModalDeliverTime() {
    return document.getElementById('modalDeliverTime')?.value || '';
}

function validateModalDeliveryDate() {
    const hint = document.getElementById('modalScheduleHint');
    const dateEl = document.getElementById('modalDeliverDate');
    if (!hint || !dateEl) {
        return true;
    }
    const v = dateEl.value;
    if (!v) {
        hint.hidden = true;
        return true;
    }
    if (!isDateAvailableForMeal(v)) {
        hint.textContent = 'This meal is not available on that day. Please pick another date.';
        hint.hidden = false;
        return false;
    }
    hint.hidden = true;
    return true;
}

function syncModalDeliveryToActions() {
    const orderButton = document.getElementById('orderButton');
    const addToCartBtn = document.querySelector('#modalAddToCartBtn');
    if (!orderButton || !addToCartBtn) {
        return;
    }
    const mealId = addToCartBtn.getAttribute('data-id');
    if (!mealId) {
        return;
    }
    const quantity = document.getElementById('quantity')?.value || '1';
    const date = getModalDeliverDate();
    const time = getModalDeliverTime();
    console.log('Syncing delivery to actions with date:', date, 'time:', time);
    const url = new URL(appPath('/meals/orders/checkout.php'), window.location.href);
    url.searchParams.set('mealId', mealId);
    url.searchParams.set('quantity', quantity);
    if (date) {
        url.searchParams.set('deliverDate', date);
    } else {
        url.searchParams.delete('deliverDate');
    }
    if (time) {
        url.searchParams.set('deliverTime', time);
    } else {
        url.searchParams.delete('deliverTime');
    }
    orderButton.setAttribute('data-href', url.toString());
    addToCartBtn.setAttribute('data-deliver-date', date);
    addToCartBtn.setAttribute('data-deliver-time', time);
}

function onModalDeliveryFieldChange() {
    validateModalDeliveryDate();
    syncModalDeliveryToActions();
}

document.addEventListener('DOMContentLoaded', () => {
    const dateEl = document.getElementById('modalDeliverDate');
    const timeEl = document.getElementById('modalDeliverTime');
    if (dateEl) {
        dateEl.addEventListener('change', onModalDeliveryFieldChange);
        dateEl.addEventListener('input', hideAddToCartBtn);
    }
    if (timeEl) {
        timeEl.addEventListener('change', onModalDeliveryFieldChange);
        timeEl.addEventListener('input', hideAddToCartBtn);
    }
});

function mealModalGoToCheckout(ev) {
    ev.preventDefault();
    ev.stopPropagation();
    const dateVal = getModalDeliverDate();
    const timeVal = getModalDeliverTime();
    if((dateVal && !timeVal) || (!dateVal && timeVal)) {
        const hint = document.getElementById('modalScheduleHint');
        hint.textContent = 'Please select a delivery date and time.';
        hint.hidden = false;
        return false;
    }
    if (dateVal && !validateModalDeliveryDate()) {
        return false;
    }
    const link = document.getElementById('orderButton');
    const href = link?.getAttribute('data-href') || '';
    if (!href) {
        return false;
    }
    const checkoutUrl = new URL(href, window.location.href);
    if (checkoutUrl.searchParams.get('mealId')) {
        window.location.assign(checkoutUrl.href);
    }
    return false;
}

function addToCart(btn, ev) {
    const dateVal = getModalDeliverDate();
    if (dateVal && !validateModalDeliveryDate()) {
        return;
    }
    const e = ev || window.event;
    if (e) {
        e.stopPropagation();
    }
    const mealId = btn.getAttribute('data-id');
    const quantity = btn.getAttribute('data-quantity');
    const deliverDate = getModalDeliverDate() || btn.getAttribute('data-deliver-date') || '';
    const deliverTime = getModalDeliverTime() || btn.getAttribute('data-deliver-time') || '';
    const params = {
        add_to_cart: '1',
        meal_id: mealId,
        quantity: quantity
    };
    if (deliverDate) {
        params.deliver_date = deliverDate;
    }
    if (deliverTime) {
        params.deliver_time = deliverTime;
    }
    fetch(appPath('/meals/explore/handleMealRequest.php'), {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: new URLSearchParams(params)
    })
        .then(response => response.json())
        .then(data => {
            if (!data.success) {
                console.error('Error: ' + data.message);
            }
            localStorage.setItem('showCartPopup', 'true');
            window.scrollTo({ top: 0, behavior: 'smooth' });
            location.reload();
        })
        .catch(error => {
            console.error('Error:', error);
        });
}

let currentSlideIndex = 0;

function changeSlide(n) {
    showSlide((currentSlideIndex += n));
}

function currentSlide(n) {
    showSlide((currentSlideIndex = n));
}

function showSlide(n) {
    const slides = document.querySelectorAll(".slideM");
    const indicators = document.querySelectorAll(".slideM-indicator");

    if (n >= slides.length) {
        currentSlideIndex = 0;
    }
    if (n < 0) {
        currentSlideIndex = slides.length - 1;
    }

    slides.forEach((slide) => slide.classList.remove("active"));
    indicators.forEach((indicator) => indicator.classList.remove("active"));

    slides[currentSlideIndex].classList.add("active");
    indicators[currentSlideIndex].classList.add("active");
}

function increaseQuantity() {
    const quantityInput = document.getElementById("quantity");
    quantityInput.value = Number.parseInt(quantityInput.value) + 1;
    updateOrderButtonHref(quantityInput.value);
}

function decreaseQuantity() {
    const quantityInput = document.getElementById("quantity");
    if (Number.parseInt(quantityInput.value) > 1) {
        quantityInput.value = Number.parseInt(quantityInput.value) - 1;
    }
    updateOrderButtonHref(quantityInput.value);
}

function placeOrder() {
    const quantity = document.getElementById("quantity").value;
    const spiceLevel = document.querySelector('input[name="spice"]:checked').value;
    const addOns = Array.from(
        document.querySelectorAll('input[name="addon"]:checked')
    ).map((el) => el.value);
    const instructions = document.querySelector(".meal-modal__textarea").value;

    alert(
        `Order placed!\nQuantity: ${quantity}\nSpice Level: ${spiceLevel}\nAdd-ons: ${addOns.join(", ") || "None"}\nInstructions: ${instructions || "None"}`
    );
}

function closeModal() {
    const slidesContainer = document.querySelector('.modal-slides-container');
    const indicatorsContainer = document.querySelector('.slideM-indicators');
    slidesContainer.innerHTML = '';
    indicatorsContainer.innerHTML = '';

    const hint = document.getElementById('modalScheduleHint');
    if (hint) {
        hint.hidden = true;
    }

    document.querySelector(".meal-modal__overlay").style.display = "none";
    let url = new URL(window.location.href);
    let params = url.searchParams;
    params.delete('mealId');
    url.search = params.toString();
    history.replaceState(null, '', url.href);
}

function updateOrderButtonHref(quantity) {
    const orderButton = document.getElementById("orderButton");
    const currentHref = orderButton.getAttribute('data-href') || '';
    const url = new URL(currentHref || '../orders/checkout.php', window.location.href);
    url.searchParams.set("quantity", quantity);
    orderButton.setAttribute('data-href', url.toString());
    const addToCartBtn = document.querySelector('.meal-modal__place-order-btn[style*="background:black"]');
    addToCartBtn.setAttribute('data-quantity', quantity);
    syncModalDeliveryToActions();
}

function showModal(id = null, clickedElem = null) {
    const unresponsiveElems = ["add-meal", "add-meal-button", "add-cart-img", "chef-profile", "chef-profile-profilename-name", "chef-profile-profilepicture",];
    if (unresponsiveElems.includes(clickedElem.className)) {
        return;
    }

    document.querySelector(".meal-modal__overlay").style.display = "flex";
    if (id != null) {
        let url = new URL(window.location.href);
        let params = url.searchParams;
        params.set('mealId', id);
        url.search = params.toString();
        history.replaceState(null, '', url.href);
        fetch(appPath('/meals/explore/handleMealRequest.php'), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams({
                get_meals: '1',
                meal_id: id
            })
        }).then(response => response.json())
            .then(data => {
                if (data.success) {
                    const meal = data.data;
                    currentMealAvailableDays = normalizeAvailableDays(meal.available_days);
                    currentMealAvailableDays.split('').forEach((bit, idx) => {
                        const dayEl = document.querySelector(`.meal-modal__day:nth-child(${idx + 1})`);
                        dayEl.classList.remove('day-active');
                        if(dayEl) {
                            if (bit === '1') {
                                dayEl.classList.add('day-active');
                                dayEl.title = 'Available';
                            } else {
                                dayEl.title = 'Not Available';
                            }
                        }})

                    const dateInput = document.getElementById('modalDeliverDate');
                    const timeInput = document.getElementById('modalDeliverTime');
                    if (dateInput) {
                        dateInput.value = '';
                    }
                    if (timeInput) {
                        timeInput.value = '';
                    }

                    document.querySelector('.meal-modal__meal-name').textContent = meal.name;
                    document.querySelector('.meal-modal__meal-price').textContent = `Rs. ${meal.price}`;
                    document.querySelector('.meal-modal__meal-description').textContent = meal.description;
                    document.getElementById("orderButton").setAttribute('data-href', `../orders/checkout.php?mealId=${meal.id}&quantity=1`);
                    const addToCartBtn = document.querySelector('#modalAddToCartBtn');
                    addToCartBtn.setAttribute('data-id', meal.id);
                    addToCartBtn.setAttribute('data-quantity', '1');
                    document.getElementById('quantity').value = '1';

                    validateModalDeliveryDate();
                    syncModalDeliveryToActions();

                    const slidesContainer = document.querySelector('.modal-slides-container');
                    const slidesImage = document.createElement('img');
                    slidesImage.classList.add('slideM');

                    const slidesIndicatorContainer = document.querySelector('.slideM-indicators');
                    const slidesIndicator = document.createElement('span');
                    slidesIndicator.classList.add('slideM-indicator');

                    if (meal.image === null) {
                        meal.images.push('default-meal.png');
                    } else {
                        meal.images.push(meal.image);
                    }
                    meal.images.forEach((imgUrl, index) => {
                        const slideImg = slidesImage.cloneNode();
                        const slideIndicator = slidesIndicator.cloneNode();
                        slideImg.src = `${APP_BASE_PATH}/uploads/meal_images/${imgUrl}`;
                        slideIndicator.onclick = () => currentSlide(index);
                        if (index === 0) {
                            slideImg.classList.add('active');
                            slideIndicator.classList.add('active');
                        }
                        slidesContainer.appendChild(slideImg);
                        slidesIndicatorContainer.appendChild(slideIndicator);
                    });

                    currentSlide(0);
                } else {
                    alert('Error fetching meal details.');
                }
            })
    }
}
