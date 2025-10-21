<link rel="stylesheet" href="/homeplate/assets/css/customer/meal-modal.css">
<div class="meal-modal__overlay" onclick="if (event.target === this) closeModal()">
    <div class="meal-modal__container">
        <!-- Close Button -->
        <button class="meal-modal__close-btn" onclick="closeModal()">&times;</button>

        <!-- Left Side - Image Slideshow -->
        <div class="modal-images">
            <div class="slideshow-container">
                <img src="/placeholder.svg?height=350&width=350" alt="Meal" class="slideM active">
                <img src="/placeholder.svg?height=350&width=350" alt="Meal" class="slideM">
                <img src="/placeholder.svg?height=350&width=350" alt="Meal" class="slideM">
                
                <button class="slideM-nav prev" onclick="changeSlide(-1)">&#10094;</button>
                <button class="slideM-nav next" onclick="changeSlide(1)">&#10095;</button>
            </div>

            <div class="slideM-indicators">
                <span class="slideM-indicator active" onclick="currentSlide(0)"></span>
                <span class="slideM-indicator" onclick="currentSlide(1)"></span>
                <span class="slideM-indicator" onclick="currentSlide(2)"></span>
            </div>
        </div>

        <!-- Right Side - Order Details -->
        <div class="meal-modal__details">
            <div>
                <div class="meal-modal__header">
                    <h2 class="meal-modal__meal-name">Chicken Tikka Masala</h2>
                    <div class="meal-modal__meal-price">$12.99</div>
                    <p class="meal-modal__meal-description">
                        Tender chicken pieces cooked in a creamy tomato-based sauce with aromatic spices. Served with basmati rice and naan bread.
                    </p>
                </div>

                <!-- Options Section -->
                <div class="meal-modal__form-section">
                    <label class="form-label">Spice Level</label>
                    <div class="options-group">
                        <label class="meal-modal__option-item">
                            <input type="radio" name="spice" value="mild" checked>
                            <span class="option-label">Mild</span>
                        </label>
                        <label class="meal-modal__option-item">
                            <input type="radio" name="spice" value="medium">
                            <span class="option-label">Medium</span>
                        </label>
                        <label class="meal-modal__option-item">
                            <input type="radio" name="spice" value="hot">
                            <span class="option-label">Hot</span>
                        </label>
                    </div>
                </div>

                <!-- Add-ons Section -->
                <div class="meal-modal__form-section">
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
                </div>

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

                <button class="meal-modal__place-order-btn" onclick="placeOrder()">Place Order</button>
            </div>
        </div>
    </div>
</div>

<script>
    let currentSlideIndex = 0;

    function changeSlide(n) {
    showSlide((currentSlideIndex += n));
    }

    function currentSlide(n) {
    showSlide((currentSlideIndex = n));
    }

    function showSlide(n) {
    const slides = document.querySelectorAll(".slide");
    const indicators = document.querySelectorAll(".indicator");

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
    }

    function decreaseQuantity() {
    const quantityInput = document.getElementById("quantity");
    if (Number.parseInt(quantityInput.value) > 1) {
        quantityInput.value = Number.parseInt(quantityInput.value) - 1;
    }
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
    document.querySelector(".meal-modal__overlay").style.display = "none";
    }

    function showModal() {
    document.querySelector(".meal-modal__overlay").style.display = "flex";
    }

</script>  