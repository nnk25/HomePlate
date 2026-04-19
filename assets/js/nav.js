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

/* Minimal nav & sidebar toggles for responsive behavior */
function toggleMobileNav(){
    document.body.classList.toggle('nav-open');
}

function openSidebar(){
    document.body.classList.add('sidebar-open');
}

function closeSidebar(){
    document.body.classList.remove('sidebar-open');
}

document.addEventListener('click', function(e){
    // close sidebar when clicking overlay
    if(e.target.classList && e.target.classList.contains('sidebar-overlay')){
        closeSidebar();
    }
});

document.addEventListener('keydown', function(e){
    if(e.key === 'Escape'){
        document.body.classList.remove('sidebar-open');
        document.body.classList.remove('nav-open');
        // close common popups if present
        const cart = document.querySelector('.cart-popup'); if(cart) cart.classList.remove('active');
        const overlay = document.querySelector('.cart-overlay'); if(overlay) overlay.classList.remove('active');
    }
});

