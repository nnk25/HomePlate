<link rel="stylesheet" href="/homeplate/assets/css/customer/meal-modal.css">
<div class="meal-modal__overlay" onclick="if (event.target === this) closeModal()">
    <div class="meal-modal__container">
        <!-- Close Button -->
        <button class="meal-modal__close-btn" onclick="closeModal()">&times;</button>

        <!-- Left Side - Image Slideshow -->
        <div class="modal-images">
            <div class="slideshow-container">
                <div class="modal-slides-container">
                </div>

                
                <button class="slideM-nav prev" onclick="changeSlide(-1)">&#10094;</button>
                <button class="slideM-nav next" onclick="changeSlide(1)">&#10095;</button>
            </div>

            <div class="slideM-indicators">
            </div>
        </div>

        <!-- Right Side - Order Details -->
        <div class="meal-modal__details">
            <div class="meal-modal__details_sections">
                <div class="meal-modal__header">
                    <h2 class="meal-modal__meal-name"></h2>
                    <div class="meal-modal__meal-price"></div>
                    <p class="meal-modal__meal-description">
                    </p>
                </div>

                <!-- <div class="meal-modal__form-section">
                    <label class="form-label">Spice Level</label>
                    <div class="options-group">
                        <label class="meal-modal__option-item">
                            <input type="radio" name="spice" value="mild" checked>
                            <span class="option-label">Mild</span>
                        </label>
                        <label class="meal-modal__option-item">
                            <input type="radio" name="spice" value="medium">
                        </label>
                        <label class="meal-modal__option-item">
                            <input type="radio" name="spice" value="hot">
                            <span class="option-label">Hot</span>
                        </label>
                    </div>
                </div> -->

                <!-- <div class="meal-modal__form-section">
                    <label class="form-label">Add-ons</label>
                    <div class="options-group">
                        <label class="meal-modal__option-item">
                            <input type="checkbox" name="addon" value="extra-rice">
                            <span class="option-label">Extra Rice</span>
                            <span class="option-price">+$2.00</span>
                        </label>
                        <label class="meal-modal__option-item">
                            <input type="checkbox" name="addon" value="extra-naan">
                            <span class="option-label">Extra Naan</span>
                            <span class="option-price">+$1.50</span>
                        </label>
                        <label class="meal-modal__option-item">
                            <input type="checkbox" name="addon" value="raita">
                            <span class="option-label">Yogurt Raita</span>
                            <span class="option-price">+$1.00</span>
                        </label>
                    </div>
                </div> -->

                <!-- Special Instructions -->
                <div class="meal-modal__form-section">
                    <label class="form-label">Special Instructions</label>
                    <textarea class="meal-modal__textarea" placeholder="Add any special requests or dietary preferences..."></textarea>
                </div>
            </div>

            <!-- Quantity and Order Button -->
            <div>
                <div class="meal-modal__quantity-section">
                    <span class="quantity-label">Quantity:</span>
                    <div class="quantity-control">
                        <button class="meal-modal__quantity-btn" onclick="decreaseQuantity()">−</button>
                        <input type="number" class="quantity-input" id="quantity" value="1" min="1">
                        <button class="meal-modal__quantity-btn" onclick="increaseQuantity()">+</button>
                    </div>
                </div>
                <button class="meal-modal__place-order-btn" style="background:black; margin-bottom: 10px;" data-id="" data-quantity="1" onclick="addToCart(this)">Add to Cart</button>
                <a href="#" id="orderButton" onclick="placeOrder(this)">
                    <button class="meal-modal__place-order-btn">Place Order</button>
                </a>
            </div>
        </div>
    </div>
</div>

<script>

        function addToCart(btn) {
            mealId = btn.getAttribute('data-id');
            quantity = btn.getAttribute('data-quantity');
            console.log(mealId, quantity);
                        event.stopPropagation();
                        fetch('handleMealRequest.php', {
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
                            location.reload()
                        })
                        .catch(error => {
                            console.error('Error:', error);
                        });
                    }

    let currentSlideIndex = 0;

    function placeOrder() {
        const quantity = document.getElementById("quantity").value;
        const instructions = document.querySelector(".meal-modal__textarea").value;

       
    }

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
        if(clickedElem.className == "add-meal" || clickedElem.className == "add-meal-button" || clickedElem.className == "add-cart-img") {
            return;
        }

    document.querySelector(".meal-modal__overlay").style.display = "flex";
        if(id != null) {
            let url = new URL(window.location.href);
            let params = url.searchParams;
            params.set('mealId', id);
            url.search = params.toString(); 
            history.replaceState(null, '', url.href);
            fetch('handleMealRequest.php', {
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
                    
                    if(meal.images.length === 0) {
                        meal.images.push('default-meal.png');
                    }
                    meal.images.forEach((imgUrl, index) => {
                        const slideImg = slidesImage.cloneNode();
                        const slideIndicator = slidesIndicator.cloneNode();
                        slideImg.src = `../../uploads/meals/${imgUrl}`;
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

</script>  