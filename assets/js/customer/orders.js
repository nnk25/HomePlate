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
  if (!tabName) return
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
  const ratingModal = document.getElementById('ratingModal');
  const ratingCloseBtn = document.getElementById('closeRatingModal');

  closeBtn.addEventListener('click', closeModal);
  modal.addEventListener('click', (e) => {
    if (e.target === modal) closeModal();
  });

  complaintCloseBtn.addEventListener('click', closeComplaintModal);
  complaintModal.addEventListener('click', (e) => {
    if (e.target === complaintModal) closeComplaintModal();
  });

  ratingCloseBtn.addEventListener('click', closeRatingModal);
  ratingModal.addEventListener('click', (e) => {
    if (e.target === ratingModal) closeRatingModal();
  });
}

function openModal(cardElement) {
  const orderData = JSON.parse(cardElement.querySelector('.order-data').getAttribute('data-order'));
  document.getElementById('modalTitle').textContent = `Order #${orderData.id}`;
  const modalItems = document.getElementById('modalItems')
  modalItems.innerHTML = '';

  document.getElementById('modalChef').textContent = orderData.chef;
  // document.getElementById('modalAddress').textContent = orderData.address;
  document.getElementById('modalSubtotal').textContent = `Rs. ${parseFloat(orderData.subtotal).toFixed(2)}`;
  document.getElementById('modalDelivery').textContent = `Rs. ${parseFloat(orderData.delivery).toFixed(2)}`;
  document.getElementById('modalTotal').textContent = `Rs. ${parseFloat(orderData.total).toFixed(2)}`;

  document.getElementById('modalItems').textContent = orderData.items;

  // Configure modal footer buttons: complaint and reorder
  const complaintBtn = document.getElementById('modalComplaintBtn');
  const reorderBtn = document.getElementById('modalReorderBtn');
  if (complaintBtn) {
    complaintBtn.onclick = (e) => { e.stopPropagation(); window.location.href = `complaints/add.php?order_id=${encodeURIComponent(orderData.id)}`; };
  }
  if (reorderBtn) {
    const status = (orderData.status || '').toString().toLowerCase();
    if (status === 'delivered' || status === 'completed') {
      reorderBtn.style.display = 'inline-block';
      reorderBtn.onclick = (e) => { e.stopPropagation(); reOrder(orderData.id, e); };
    } else {
      reorderBtn.style.display = 'none';
      reorderBtn.onclick = null;
    }
  }

  document.getElementById('orderModal').classList.add('active');
}

function openRatingModal(orderId, event) {
  event.stopPropagation();
  // find order-data element matching this orderId (data-order may be HTML-escaped)
  let orderDataEl = document.querySelector(`[data-order-id="${orderId}"]`);
  if (!orderDataEl) {
    // fallback: search all .order-data for matching id inside JSON
    document.querySelectorAll('.order-data').forEach(el => {
      if (!orderDataEl) {
        try {
          const d = JSON.parse(el.getAttribute('data-order'));
          if (d && String(d.id) === String(orderId)) orderDataEl = el;
        } catch (e) {}
      }
    });
  }
  const orderData = orderDataEl ? JSON.parse(orderDataEl.getAttribute('data-order')) : null;
  document.getElementById('ratingOrderId').textContent = `Order #${orderId}`;
  document.getElementById('chefRating').setAttribute('data-chef-id', `${orderData.chefId}`);
  document.getElementById('driverRating').setAttribute('data-driver-id', `${orderData.driverId}`);
  document.getElementById('chef-rating-notifier').textContent = '';
  document.getElementById('chefReview').value = '';
  document.getElementById('driver-rating-notifier').textContent = '';
  document.getElementById('chef-rating-notifier').style.color = '#3BB44A';
  document.getElementById('driver-rating-notifier').style.color = '#3BB44A';

  const mealRatingList = document.getElementById('mealRatingList');
  mealRatingList.innerHTML = '';
  const mealIds = orderData.mealIds.split(',');
  const mealNames = orderData.items.split(', ');
  mealNames.forEach((mealName, i) => {
    const mealRow = document.createElement('div');
    mealRow.classList.add('meal-rating-row');
    mealRow.innerHTML = `
      <span>${mealName}</span>
      <div class="star-rating" data-rating="meal" data-meal-id="${mealIds[i]}">
        <span class="star" data-value="1">★</span>
        <span class="star" data-value="2">★</span>
        <span class="star" data-value="3">★</span>
        <span class="star" data-value="4">★</span>
        <span class="star" data-value="5">★</span>
      </div>
      <p style="text-align:center; color: #3BB44A; font-size: 12px;" class="rating-notifier"></p>
    `;
    mealRatingList.appendChild(mealRow);
  });

  starRatings();

  // Prefill existing ratings (if any) without sending new requests
  if (orderData && orderData.ratings) {
    const r = orderData.ratings;
    // chef rating: DB may store 'cook' as reviewee_type
    const chefRatingData = r.chef || r.cook || null;
    if (chefRatingData) {
      const chefEl = document.getElementById('chefRating');
      // set stars visually
      const chefStars = chefEl.querySelectorAll('.star');
      chefStars.forEach((star, idx) => {
        if (idx < chefRatingData.rating) star.classList.add('active'); else star.classList.remove('active');
        star.style.color = star.classList.contains('active') ? '#3bb44a' : '#ddd';
      });
      if (chefRatingData.review_text) document.getElementById('chefReview').value = chefRatingData.review_text;
      document.getElementById('chef-rating-notifier').textContent = 'Previously rated';
    }

    // driver rating
    if(orderData.delivery_method && String(orderData.delivery_method).toLowerCase() == 'pickup') {
      document.getElementById("driverRatingSection").style.display = 'none'; 
    } else document.getElementById("driverRatingSection").style.display = 'block';
    

    const driverRatingData = r.driver || null;
      if (driverRatingData) {
        const driverEl = document.getElementById('driverRating');
        const driverStars = driverEl.querySelectorAll('.star');
        driverStars.forEach((star, idx) => {
          if (idx < driverRatingData.rating) star.classList.add('active'); else star.classList.remove('active');
          star.style.color = star.classList.contains('active') ? '#3bb44a' : '#ddd';
        });
        document.getElementById('driver-rating-notifier').textContent = 'Previously rated';
      }
    

    // meal ratings (may be multiple)
    if (r.meal) {
      document.querySelectorAll('#mealRatingList .meal-rating-row').forEach(row => {
        const mealId = row.querySelector('.star-rating').getAttribute('data-meal-id');
        if (r.meal[mealId]) {
          const mr = r.meal[mealId];
          const stars = row.querySelectorAll('.star');
          stars.forEach((star, idx) => {
            if (idx < mr.rating) star.classList.add('active'); else star.classList.remove('active');
            star.style.color = star.classList.contains('active') ? '#3bb44a' : '#ddd';
          });
          const notifier = row.querySelector('.rating-notifier');
          if (mr.review_text) notifier.textContent = 'Previously rated';
        }
      });
    }
  }
  document.getElementById('ratingModal').classList.add('active');
}

function openComplaintModal(orderId, event) {
  event.stopPropagation()
  const orderData = JSON.parse(document.querySelector(`[data-order-id="${orderId}"].order-data`).getAttribute('data-order'));
  document.getElementById('complaintOrderId').textContent = `Order #${orderId}`;
  document.getElementById('complaintAgainstId').value = orderData.chefId;
  const mealIds = orderData.mealIds.split(',');
  const mealNames = orderData.items.split(', ');
  const mealSelect = document.getElementById('complaintMealSection').querySelector('select');
  mealIds.forEach((mealId, i) => {
    const option = document.createElement('option');
    option.value = mealId;
    option.textContent = mealNames[i];
    mealSelect.appendChild(option);
  });

  document.getElementById('complaintModal').classList.add('active');
}

function closeModal() {
  document.getElementById('orderModal').classList.remove('active');
}

function closeComplaintModal() {
  document.getElementById('complaintModal').classList.remove('active');
  document.getElementById('complaintMealSection').querySelector('select').innerHTML = ''
}

function closeRatingModal() {
  document.getElementById('ratingModal').classList.remove('active');
}

function makeComplaint() {
  const orderId = document.getElementById('complaintOrderId').textContent.replace('Order #', '');
  const complaintType = document.getElementById('complaintAgainst').value;
  const complaintAgainstId = complaintType === 'meal' ? document.getElementById('complaintMealSection').querySelector('select').value : document.getElementById('complaintAgainstId').value;;
  const complaintText = document.getElementById('complaintText').value;

  fetch('../../api/customer/handleReOrder.php',
    {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({
        orderId: orderId,
        complaintType: complaintType,
        complaintAgainstId: complaintAgainstId,
        complaintText: complaintText
      })
    }).then(response => response.json())
    .then(data => {
      if (data.success) {
        closeComplaintModal();
      } else {
        document.getElementById('complaintError').textContent = 'Error submitting complaint. ';
        console.log(data.error)
      }
    })
}

function handleComplaintSelectChange(event) {
  if (event.target.value === 'meal') {
    document.getElementById("complaintMealSection").classList.remove('tab-content')
  } else {
    document.getElementById("complaintMealSection").classList.add('tab-content')
    const orderId = document.getElementById("complaintOrderId").textContent.replace('Order #', '');

    const orderData = JSON.parse(document.querySelector(`[data-order-id="${orderId}"].order-data`).getAttribute('data-order'));
    console.log(orderData)
    if (event.target.value === "driver" && orderData.driverId) {
      document.getElementById("complaintAgainstId").value = orderData.driverId
    }
    if (event.target.value === "chef" && orderData.chefId) {
      document.getElementById("complaintAgainstId").value = orderData.chefId

    }
  }
}

// Action Functions
function trackOrder(orderId, event) {
  event.stopPropagation();
  // find order-data element matching this orderId (data-order may be HTML-escaped)
  let orderDataEl = document.querySelector(`[data-order-id="${orderId}"]`);
  if (!orderDataEl) {
    document.querySelectorAll('.order-data').forEach(el => {
      if (!orderDataEl) {
        try {
          const d = JSON.parse(el.getAttribute('data-order'));
          if (d && String(d.id) === String(orderId)) orderDataEl = el;
        } catch (e) {}
      }
    });
  }
  let orderData = null;
  if (orderDataEl) {
    try {
      orderData = JSON.parse(orderDataEl.getAttribute('data-order'));
    } catch (e) {
      try {
        // attempt unescape
        orderData = JSON.parse(orderDataEl.getAttribute('data-order').replace(/&quot;/g, '"'));
      } catch (err) {
        orderData = null;
      }
    }
  }
  const deliveryMethod = orderData && orderData.delivery_method ? String(orderData.delivery_method).toLowerCase() : '';
  if (deliveryMethod === 'pickup' || deliveryMethod === 'self_pickup') {
    window.location.href = `status/self-pickup.php?orderNumber=${orderId}`;
  } else {
    window.location.href = `status/index.php?orderNumber=${orderId}`;
  }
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
        location.href = `checkout.php?cartId=${data.cartId}`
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
    console.log(rating)
    const stars = rating.querySelectorAll('.star');
    stars.forEach(star => {
      star.classList.remove('active')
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
        orderId: document.getElementById('ratingOrderId').textContent.replace('Order #', ''),
        ratingType: ratingElement.getAttribute('data-rating'),
        ratedId: parseInt(ratingElement.getAttribute(`data-${ratingElement.getAttribute('data-rating')}-id`)),
        ratingValue: parseInt(value),
        reviewText: (ratingElement.getAttribute('data-rating') === 'chef') ? (document.getElementById('chefReview') ? document.getElementById('chefReview').value.trim() : '') : ''
      })
    })
    .then(response => response.json())
    .then(data => {
      const ratingType = ratingElement.getAttribute('data-rating');
      const notifier = ratingType === 'meal'
        ? ratingElement.closest('.meal-rating-row').querySelector('.rating-notifier')
        : document.getElementById(`${ratingType}-rating-notifier`);

      if (data.success) {
        notifier.style.color = '#3BB44A';
        notifier.textContent = 'Rating submitted successfully!';
      } else {
        notifier.style.color = 'red';
        notifier.textContent = 'Error submitting rating. Please try again.';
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


function cancelOrder(orderId, event) {
  event.stopPropagation(); 
  if (!confirm('Are you sure you want to cancel this order?')) {
    return;
  }
  fetch('../../api/customer/handleReOrder.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
    },
    body: JSON.stringify({action: 'cancelOrder', orderId: orderId }),
  })
    .then(response => response.json())
    .then(() => location.reload())
}