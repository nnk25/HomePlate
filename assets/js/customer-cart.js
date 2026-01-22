
function addToCartBtn(mealId) {
     event.stopPropagation();
     fetch('handleMealRequest.php', {
         method: 'POST',
         headers: {
             'Content-Type': 'application/x-www-form-urlencoded',
         },
         body: new URLSearchParams({
             'add_to_cart': '1',
             'meal_id': mealId
         })
     })
     .then(response => response.json())
     .then(data => {
         if(!data.success) {
             console.error('Error: ' + data.message);
         }
         // localStorage.setItem('showCartPopup', 'true');
         // window.scrollTo({ top: 0, behavior: 'smooth' });
         location.reload()
         toggleCartPopup()
     })
     .catch(error => {
         console.error('Error:', error);
     });
 }


 function toggleCartPopup() {
 const popup = document.querySelector('.cart-popup');
 const overlay = document.querySelector('.cart-overlay');
 // console.log(overlay)
 popup.classList.toggle('active');
 overlay.classList.toggle('active');
 }
 