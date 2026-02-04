        
function showRequestEditBox(mealId) {
    const editBox = document.querySelector(`.item-customization[data-meal-id='${mealId}']`);
    if (editBox.style.display !== "block") {
        editBox.style.display = 'block';       
    } else {
        editBox.style.display = 'none';
    }
}

const paymentRadios = document.querySelectorAll('input[name="payment"]')
const cardDetails = document.getElementById("card-details")

paymentRadios.forEach((radio) => {
    radio.addEventListener("change", function () {
        if (this.value === "card") {
            cardDetails.classList.add("active")
            document.querySelector('input[name="card_payment"]').value = "1"
        } else {
            cardDetails.classList.remove("active")
            document.querySelector('input[name="card_payment"]').value = "0"

        }
    })
})

// Delivery fee update
const deliveryRadios = document.querySelectorAll('input[name="delivery"]')
const deliveryFeeElement = document.getElementById("delivery-fee")
const totalAmountElement = document.getElementById("total-amount")

deliveryRadios.forEach((radio) => {
    radio.addEventListener("change", function () {
        const subtotal = parseFloat(document.getElementById("subtotal").textContent.replace("Rs. ", ""))
        console.log(subtotal)
        let deliveryFee = 0

        if (this.value === "delivery") {
            const deliveryVal = document.getElementById("option-delivery-fee").textContent.trim()
            deliveryFee = deliveryVal ? parseFloat(deliveryVal) : 0
            deliveryFeeElement.textContent = `+Rs. ${deliveryFee.toFixed(2)}`
        } else {
            deliveryFeeElement.textContent = "Free"
        }

        const total = subtotal + deliveryFee
        totalAmountElement.textContent = "Rs. " + total.toFixed(2)
    })
})

// Card number formatting
const cardNumberInput = document.getElementById("card-number")
if (cardNumberInput) {
    cardNumberInput.addEventListener("input", (e) => {
        const value = e.target.value.replace(/\s/g, "")
        const formattedValue = value.replace(/(\d{4})/g, "$1 ").trim()
        e.target.value = formattedValue
    })
}

// Expiry date formatting
const expiryInput = document.getElementById("expiry")
if (expiryInput) {
    expiryInput.addEventListener("input", (e) => {
        let value = e.target.value.replace(/\D/g, "")
        if (value.length >= 2) {
            value = value.slice(0, 2) + "/" + value.slice(2, 4)
        }
        e.target.value = value
    })
}

// CVV only numbers
const cvvInput = document.getElementById("cvv")
if (cvvInput) {
    cvvInput.addEventListener("input", (e) => {
        e.target.value = e.target.value.replace(/\D/g, "")
    })
}

// Saved address selection functionality
const savedAddressRadios = document.querySelectorAll('input[name="saved-address"]')
const addressForm = document.querySelector(".address-form")
const savedAddressesSection = document.querySelector(".saved-addresses-section")
const useDifferentAddressBtn = document.querySelector(".use-different-address-btn")
const backToSavedBtn = document.querySelector(".back-to-saved-btn")

// Handle saved address selection
savedAddressRadios.forEach((radio) => {
    radio.addEventListener("change", function () {
        const addressData = JSON.parse(this.dataset.address)
        document.getElementById("full-name").value = addressData.name
        document.getElementById("phone").value = addressData.phone
        document.getElementById("address").value = addressData.address
        document.getElementById("city").value = addressData.city
        document.getElementById("postal").value = addressData.postal
    })
})

// Show address form when "Use Different Address" is clicked
useDifferentAddressBtn.addEventListener("click", () => {
    savedAddressesSection.style.display = "none"
    addressForm.style.display = "block"
    //change hidden input value
    document.querySelector('input[name="use_different_address"]').value = "1"
    // Clear form fields
    document.getElementById("full-name").value = ""
    document.getElementById("phone").value = ""
    document.getElementById("address").value = ""
    document.getElementById("city").value = ""
    document.getElementById("postal").value = ""
    document.getElementById("instructions").value = ""
    // Uncheck saved address radios
    savedAddressRadios.forEach((radio) => (radio.checked = false))
})

// Go back to saved addresses
backToSavedBtn.addEventListener("click", (e) => {
    e.preventDefault()
    savedAddressesSection.style.display = "block"
    addressForm.style.display = "none"
    document.querySelector('input[name="use_different_address"]').value = "0"
})

// Place order button
/*const placeOrderBtn = document.querySelector(".place-order-btn")
placeOrderBtn.addEventListener("click", () => {
    const fullName = document.getElementById("full-name").value
    const phone = document.getElementById("phone").value
    const address = document.getElementById("address").value
    const city = document.getElementById("city").value
    const postal = document.getElementById("postal").value

    if (!fullName || !phone || !address || !city || !postal) {
        alert("Please fill in all required delivery information")
        return
    }

    const paymentMethod = document.querySelector('input[name="payment"]:checked').value

    if (paymentMethod === "card") {
        const cardName = document.getElementById("card-name").value
        const cardNumber = document.getElementById("card-number").value
        const expiry = document.getElementById("expiry").value
        const cvv = document.getElementById("cvv").value

        if (!cardName || !cardNumber || !expiry || !cvv) {
            alert("Please fill in all card details")
            return
        }
    }

    alert("Order placed successfully! Your order will be delivered soon.")
    // Here you would typically send the order data to your backend
})*/

// // Continue shopping button
// const continueShoppingBtn = document.querySelector(".continue-shopping-btn")
// continueShoppingBtn.addEventListener("click", () => {
//     window.history.back()
// })

// Promo code apply
// const promoBtn = document.querySelector(".promo-btn")
// promoBtn.addEventListener("click", () => {
//     const promoCode = document.getElementById("promo-code").value
//     if (promoCode.trim()) {
//         alert('Promo code "' + promoCode + '" applied successfully!')
//         document.getElementById("promo-code").value = ""
//     } else {
//         alert("Please enter a promo code")
//     }
// })
