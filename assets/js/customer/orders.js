// Initialize
document.addEventListener('DOMContentLoaded', () => {
  initTabs();
  initModal();
});

// Tab Navigation
function initTabs() {
  const tabBtns = document.querySelectorAll('.tab-btn');
  tabBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      const tabName = btn.getAttribute('data-tab');
      switchTab(tabName);
    });
  });
}

function switchTab(tabName) {
  // Update active tab button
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

  closeBtn.addEventListener('click', closeModal);
  modal.addEventListener('click', (e) => {
    if (e.target === modal) closeModal();
  });
}

function openModal(cardElement) {
  const orderData = JSON.parse(cardElement.querySelector('.order-data').getAttribute('data-order'));
  
  document.getElementById('modalTitle').textContent = `Order #${orderData.id}`;
  document.getElementById('modalItems').textContent = orderData.items;
  document.getElementById('modalChef').textContent = orderData.chef;
  document.getElementById('modalAddress').textContent = orderData.address;
  document.getElementById('modalSubtotal').textContent = `$${orderData.subtotal.toFixed(2)}`;
  document.getElementById('modalDelivery').textContent = `$${orderData.delivery.toFixed(2)}`;
  document.getElementById('modalTotal').textContent = `$${orderData.total.toFixed(2)}`;

  document.getElementById('orderModal').classList.add('active');
}

function closeModal() {
  document.getElementById('orderModal').classList.remove('active');
}

// Action Functions
function trackOrder(orderId, event) {
  event.stopPropagation();
  window.location.href = `status/index.php?orderNumber=${orderId}`;
}

function reorder(orderId, event) {
  event.stopPropagation();
  alert(`Reordering ${orderId} - Implementation required`);
}
