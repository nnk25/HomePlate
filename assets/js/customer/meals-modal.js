function addToCart(btn) {
            const mealId = btn.getAttribute('data-id');
            const quantity = btn.getAttribute('data-quantity');
            console.log(mealId, quantity);
            event.stopPropagation();
            fetch('/homeplate/meals/explore/handleMealRequest.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({
                    'add_to_cart': '1',
                    'meal_id': mealId,
                    'quantity': quantity
                })
            })
            .then(response => response.json())
            .then(data => {
                if(!data.success) {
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
    // Clear previous images and indicators
    const slidesContainer = document.querySelector('.modal-slides-container');
    const indicatorsContainer = document.querySelector('.slideM-indicators');
    slidesContainer.innerHTML = '';
    indicatorsContainer.innerHTML = '';

        document.querySelector(".meal-modal__overlay").style.display = "none";
        let url = new URL(window.location.href);
                let params = url.searchParams;
                params.delete('mealId');
                url.search = params.toString(); 
                history.replaceState(null, '', url.href);
    }

    function updateOrderButtonHref(quantity) {
        const orderButton = document.getElementById("orderButton");

        const url = new URL(orderButton.href, window.location.origin);

        url.searchParams.set("quantity", quantity);

        orderButton.href = url.toString();
    const addToCartBtn = document.querySelector('.meal-modal__place-order-btn[style*="background:black"]');
        addToCartBtn.setAttribute('data-quantity', quantity);
    }

    function showModal(id=null, clickedElem=null) {
        const unresponsiveElems = ["add-meal", "add-meal-button", "add-cart-img", "chef-profile", "chef-profile-profilename-name", "chef-profile-profilepicture", ];
        if(unresponsiveElems.includes(clickedElem.className)) {
            return;
        }

    document.querySelector(".meal-modal__overlay").style.display = "flex";
        if(id != null) {
            let url = new URL(window.location.href);
            let params = url.searchParams;
            params.set('mealId', id);
            url.search = params.toString(); 
            history.replaceState(null, '', url.href);
            fetch('/homeplate/meals/explore/handleMealRequest.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({
                    get_meals: '1',
                    meal_id: id
                })
            })            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    const meal = data.data;
                    console.log(meal)
                    document.querySelector('.meal-modal__meal-name').textContent = meal.name;
                    document.querySelector('.meal-modal__meal-price').textContent = `Rs. ${meal.price}`;
                    document.querySelector('.meal-modal__meal-description').textContent = meal.description;
                    document.getElementById("orderButton").href = `../orders/checkout.php?mealId=${meal.id}&quantity=1`;
                    const addToCartBtn = document.querySelector('.meal-modal__place-order-btn[style*="background:black"]');
                    addToCartBtn.setAttribute('data-id', meal.id);

                    const slidesContainer = document.querySelector('.modal-slides-container');
                    const slidesImage = document.createElement('img');
                    slidesImage.classList.add('slideM');

                    const slidesIndicatorContainer = document.querySelector('.slideM-indicators');
                    const slidesIndicator = document.createElement('span');
                    slidesIndicator.classList.add('slideM-indicator');
                    
                    if(meal.image === null) {
                        meal.images.push('default-meal.png');
                    } else {
                        meal.images.push(meal.image);
                    }
                    meal.images.forEach((imgUrl, index) => {
                        const slideImg = slidesImage.cloneNode();
                        const slideIndicator = slidesIndicator.cloneNode();
                        slideImg.src = `/homeplate/uploads/meals/${imgUrl}`;
                        slideIndicator.onclick = () => currentSlide(index);
                        if(index === 0) {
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
