<?php require_once __DIR__ . '/../../config.php'; ?>
<link rel="stylesheet" href="<?= asset_url('css/customer/meal-modal.css') ?>">
<script src="<?= asset_url('js/customer/meals-modal.js') ?>"></script>
<div class="meal-modal__overlay" onclick="if (event.target === this) closeModal()">
    <div class="meal-modal__container">
        <!-- Close Button -->
        <button class="meal-modal__close-btn" onclick="closeModal()">&times;</button>

        <!-- Left Side - Image Slideshow -->
        <div class="modal-images">
            <div class="slideshow-container">
                <div class="modal-slides-container">
                </div>

<!--                 
                <button class="slideM-nav prev" onclick="changeSlide(-1)">&#10094;</button>
                <button class="slideM-nav next" onclick="changeSlide(1)">&#10095;</button> -->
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
                    <p class="meal-modal__meal-description"></p>
                    <p class="meal-modal__meal-description">Available Days:</p>
                    <div class="meal-modal__meal-days">
                        <?php
                        $daysOfWeek = ['M', 'T', 'W', 'T', 'F', 'S', 'S'];
                        foreach ($daysOfWeek as $day) {
                            echo "<span class='meal-modal__day'>$day</span>";
                        }
                        ?>
                    </div>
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

                <!-- <div class="meal-modal__form-section">
                    <label class="form-label">Special Instructions</label>
                    <textarea class="meal-modal__textarea" placeholder="Add any special requests or dietary preferences..."></textarea>
                </div> -->

                <div class="meal-modal__form-section meal-modal__delivery-schedule">
                    <label class="form-label" for="modalDeliverDate">Delivery day <span class="meal-modal__optional">(optional)</span></label>
                    <input type="date" id="modalDeliverDate" class="meal-modal__schedule-input"
                        min="<?= date('Y-m-d') ?>"
                        max="<?= date('Y-m-d', strtotime('+1 month')) ?>"
                        value="">
                    <label class="form-label" for="modalDeliverTime">Delivery time <span class="meal-modal__optional">(optional)</span></label>
                    <input type="time" id="modalDeliverTime" class="meal-modal__schedule-input" value="">
                    <p class="meal-modal__schedule-hint" id="modalScheduleHint" hidden></p>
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
                <button class="meal-modal__place-order-btn" style="background:black; margin-bottom: 10px;" data-id="" data-quantity="1" onclick="addToCart(this, event)">Add to Cart</button>
                <a href="#" id="orderButton">
                    <button type="button" class="meal-modal__place-order-btn" onclick="mealModalGoToCheckout(event)">Place Order</button>
                </a>
            </div>
        </div>
    </div>
</div>

