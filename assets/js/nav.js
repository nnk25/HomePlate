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

