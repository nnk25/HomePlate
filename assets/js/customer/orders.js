// Initialize
document.addEventListener('DOMContentLoaded', () => {
  initTabs();
  initModal();
});

function initTabs() {
  const tabBtns = document.querySelectorAll('.tab-btn');
  tabBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      const tabName = btn.getAttribute('data-tab');
      switchTab(tabName);
    });
  });
  const urlHash = window.location.hash.replace('#', '');
  switchTab(urlHash)  
}

function switchTab(tabName) {
  // Update active tab button
  if(!tabName) return
  window.location.hash = tabName
  document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.classList.remove('active');
  });
  document.querySelector(`[data-tab="${tabName}"]`).classList.add('active');

  // Update active tab content
  document.querySelectorAll('.tab-content').forEach(content => {
    content.classList.remove('active');
  });
  document.getElementById(tabName).classList.add('active');
}

// Modal Functions
function initModal() {
  const modal = document.getElementById('orderModal');
  const closeBtn = document.getElementById('closeModal');
  const complaintModal = document.getElementById('complaintModal');
  const complaintCloseBtn = document.getElementById('closeComplaintModal');

  closeBtn.addEventListener('click', closeModal);
  modal.addEventListener('click', (e) => {
    if (e.target === modal) closeModal();
  });
  complaintCloseBtn.addEventListener('click', closeComplainteModal);
  complaintModal.addEventListener('click', (e) => {
    if (e.target === modal) closeComplaintMoal();
  });
}

function openModal(cardElement) {
  const orderData = JSON.parse(cardElement.querySelector('.order-data').getAttribute('data-order'));
  document.getElementById('modalTitle').textContent = `Order #${orderData.id}`;
  document.getElementById('modalItems').textContent = orderData.items;
  document.getElementById('modalChef').textContent = orderData.chef;
  // document.getElementById('modalAddress').textContent = orderData.address;
  document.getElementById('modalSubtotal').textContent = `$${orderData.subtotal.toFixed(2)}`;
  document.getElementById('modalDelivery').textContent = `$${orderData.delivery.toFixed(2)}`;
  document.getElementById('modalTotal').textContent = `$${orderData.total.toFixed(2)}`;

  // Show rating section only for completed orders
  const ratingSection = document.getElementById('ratingSection');
  if (orderData.status === 'Completed') {
    document.getElementById('chefRating').setAttribute('data-chef-id', `${orderData.chefId}`);
    document.getElementById('driverRating').setAttribute('data-driver-id', `${orderData.driverId}`);
    ratingSection.style.display = 'block';
    starRatings(); // Placeholder for initStarRatings function
  } else {
    ratingSection.style.display = 'none';
  }

  document.getElementById('orderModal').classList.add('active');
}

function openComplaintModal(orderId) {
  document.getElementById('complaintOrderId').textContent = `Order #${orderData.id}`;

  document.getElementById('complaintModal').classList.add('active');
}

function closeModal() {
  document.getElementById('orderModal').classList.remove('active');
}

function closeComplaintModal() {
  document.getElementById('complaintModal').classList.remove('active');
}

// Action Functions
function trackOrder(orderId, event) {
  event.stopPropagation();
  window.location.href = `status/index.php?orderNumber=${orderId}`;
}

function reOrder(orderNumber, event) {
    event.stopPropagation(); // Prevent the click event from bubbling up
    fetch('../../api/customer/handleReOrder.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ order_number: orderNumber }),
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.href=`checkout.php?cartId=${data.cartId}`
        } else {
            alert('Failed to reorder the order. Please try again.');
        }
    })
    .catch((error) => {
        console.error('Error:', error);
    });
}
// Star Rating System
function initStarRatings() {
  const starRatings = document.querySelectorAll('.star-rating');
  starRatings.forEach(rating => {
    const stars = rating.querySelectorAll('.star');
    stars.forEach(star => {
      star.addEventListener('click', () => {
        const value = star.getAttribute('data-value');
        const ratingType = rating.getAttribute('data-rating');
        setStarRating(rating, value);
        console.log(`[v0] ${ratingType} rated: ${value} stars`);
      });
      
      star.addEventListener('mouseover', () => {
        const value = star.getAttribute('data-value');
        highlightStars(rating, value);
      });
    });
    
    rating.addEventListener('mouseout', () => {
      resetStarHighlight(rating);
    });
  });
}

function setStarRating(ratingElement, value) {
  const stars = ratingElement.querySelectorAll('.star');
  stars.forEach((star, index) => {
    if (index < value) {
      star.classList.add('active');
    } else {
      star.classList.remove('active');
    }
  });
  fetch('../../api/customer/handleRatings.php', 
  {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json'
    },
    body: JSON.stringify({
      orderId: document.getElementById('modalTitle').textContent.replace('Order #', ''),
      ratingType: ratingElement.getAttribute('data-rating'),
      ratedId: parseInt(ratingElement.getAttribute(`data-${ratingElement.getAttribute('data-rating')}-id`)),
      ratingValue: parseInt(value)
    })
  })
  .then(response => response.json())
  .then(data => {
    if(data.success) {
      document.getElementById(`${ratingElement.getAttribute('data-rating')}-rating-notifier`).textContent = 'Rating submitted successfully!';
    } else {
      document.getElementById(`${ratingElement.getAttribute('data-rating')}-rating-notifier`).style.color = 'red';
      document.getElementById(`${ratingElement.getAttribute('data-rating')}-rating-notifier`).textContent = 'Error submitting rating. Please try again.';
    }
  })
}

function highlightStars(ratingElement, value) {
  const stars = ratingElement.querySelectorAll('.star');
  stars.forEach((star, index) => {
    if (index < value) {
      star.style.color = '#3bb44a';
    } else {
      star.style.color = '#ddd';
    }
  });
}

function resetStarHighlight(ratingElement) {
  const stars = ratingElement.querySelectorAll('.star');
  stars.forEach(star => {
    if (star.classList.contains('active')) {
      star.style.color = '#3bb44a';
    } else {
      star.style.color = '#ddd';
    }
  });
}

// Placeholder function for initStarRatings
function starRatings() {
  console.log('Star ratings functionality needs to be implemented.');
  initStarRatings()
  
}
