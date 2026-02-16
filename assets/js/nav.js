function toggleCartPopup() {

    const popup = document.querySelector('.cart-popup');
    console.log("searechnav")
    const overlay = document.querySelector('.cart-overlay');
    popup.classList.toggle('active');
    overlay.classList.toggle('active');
}


document.querySelector(".cart-overlay").addEventListener('click', (e) => {
    const popup = document.querySelector('.cart-popup');
    if (popup.classList.contains('active')) {
        popup.classList.remove('active');
    }
})


function handleDeliveryOptionChange() {
    const deliveryOption = document.querySelector('#deliverTime').value;
    const addressField = document.getElementById('navDate');
    const searchInput = document.querySelector('.search-input');
    if (deliveryOption === 'scheduleLater') {
        addressField.style.display = 'block';
        searchInput.style.width = '490px';
    } else {
        addressField.style.display = 'none';
        searchInput.style.width = '600px';
    }
}
