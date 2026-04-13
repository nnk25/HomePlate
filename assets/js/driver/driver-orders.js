(function () {
  const API = '../../api/driver';
  const toggleEl = document.getElementById('ordersStatusToggle');
  const toggleTextEl = document.getElementById('ordersStatusText');

  const statusMap = {
    pending: { text: 'Order Placed', className: 'status-pickup' },
    confirmed: { text: 'Confirmed', className: 'status-pickup' },
    preparing: { text: 'Preparing', className: 'status-pickup' },
    ready: { text: 'Ready for Pickup', className: 'status-pickup' },
    picked_up: { text: 'In Delivery', className: 'status-delivery' },
    delivered: { text: 'Delivered', className: 'status-completed' },
    cancelled: { text: 'Cancelled', className: 'status-completed' },
  };

  function getStatusDisplay(status) {
    return statusMap[status] || { text: status, className: 'status-pickup' };
  }

  function getTimeAgo(timestamp) {
    if (!timestamp) return '';
    const time = new Date(timestamp.replace(' ', 'T')).getTime();
    if (Number.isNaN(time)) return '';
    const diff = Math.floor((Date.now() - time) / 1000);
    if (diff < 60) return diff + ' seconds ago';
    if (diff < 3600) return Math.floor(diff / 60) + ' minutes ago';
    if (diff < 86400) return Math.floor(diff / 3600) + ' hours ago';
    return Math.floor(diff / 86400) + ' days ago';
  }

  function escapeHtml(s) {
    if (s == null) return '';
    const d = document.createElement('div');
    d.textContent = s;
    return d.innerHTML;
  }

  function renderActiveOrders(orders) {
    const el = document.getElementById('active-orders');
    if (!el) return;
    if (!orders.length) {
      el.innerHTML =
        '<div style="text-align: center; padding: 40px; color: #666;"><p style="font-size: 18px;">No active orders at the moment</p></div>';
      return;
    }
    el.innerHTML = orders
      .map((order) => {
        const statusInfo = getStatusDisplay(order.status);
        const customerName = escapeHtml(
          `${order.customer_first_name || ''} ${order.customer_last_name || ''}`.trim() || 'Unknown Customer'
        );
        const address = escapeHtml(
          `${order.address_line1 || ''} ${order.address_line2 || ''}`.trim()
        );
        const fullAddress = escapeHtml(
          `${address ? address + ', ' : ''}${order.city || ''}, ${order.state || ''}`
        );
        const onum = escapeHtml(order.order_number);
        const onumJs = String(order.order_number)
          .replace(/\\/g, '\\\\')
          .replace(/'/g, "\\'");
        const rawPhone = (order.customer_phone || '').toString();
        const telDigits = rawPhone.replace(/[^\d+]/g, '');
        const phone = escapeHtml(rawPhone);
        const items = order.items || 'No items';
        return `<div class="order-card">
          <div class="order-header">
            <div>
              <div class="order-id">Order #${onum}</div>
              <div class="order-time">Placed ${escapeHtml(getTimeAgo(order.created_at))}</div>
            </div>
            <span class="order-status ${statusInfo.className}">${escapeHtml(statusInfo.text)}</span>
          </div>
          <div class="order-details">
            <div class="restaurant-info">
              <img src="/placeholder.svg?height=40&width=40" alt="" class="restaurant-avatar">
              <div class="restaurant-name">${escapeHtml(order.business_name || 'Unknown Restaurant')}</div>
            </div>
            <div class="customer-info">
              <svg class="info-icon" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
              <span class="info-text">${customerName}</span>
            </div>
            <div class="customer-info">
              <svg class="info-icon" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
              <span class="info-text">${fullAddress || 'Address not available'}</span>
            </div>
            <div class="customer-info">
              <svg class="info-icon" fill="currentColor" viewBox="0 0 24 24"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>
              <span class="info-text">${phone || 'No phone'}</span>
            </div>
          </div>
          <div class="order-items"><div class="item-list">${items}</div></div>
          <div class="earnings-info">
            <div class="earnings-amount">Rs ${Number(order.delivery_fee || 0).toFixed(2)} + Tips</div>
            <div class="time-info">Estimated: 8 mins</div>
          </div>
          <div class="order-actions">
            ${
              telDigits
                ? `<button type="button" class="action-btn btn-secondary" onclick="window.location.href='tel:${telDigits}'">Call Customer</button>`
                : ''
            }
            ${
              order.status === 'picked_up' || (order.status === 'ready' && order.delivery_agent_id)
                ? `<button type="button" class="action-btn btn-primary" onclick="window.HomePlateDriver.continueDelivery('${onumJs}')">Continue Delivery</button>`
                : `<button type="button" class="action-btn btn-primary" onclick="window.HomePlateDriver.startDelivery('${onumJs}')">Accept Order</button>`
            }
          </div>
        </div>`;
      })
      .join('');
  }

  function renderCompletedOrders(orders) {
    const el = document.getElementById('completed-orders');
    if (!el) return;
    if (!orders.length) {
      el.innerHTML =
        '<div style="text-align: center; padding: 40px; color: #666;"><p style="font-size: 18px;">No completed orders yet</p></div>';
      return;
    }
    el.innerHTML = orders
      .map((order) => {
        const statusInfo = getStatusDisplay(order.status);
        const customerName = escapeHtml(
          `${order.customer_first_name || ''} ${order.customer_last_name || ''}`.trim() || 'Unknown Customer'
        );
        const onum = escapeHtml(order.order_number);
        const items = order.items || 'No items';
        const doneAt = order.actual_delivery_time || order.created_at;
        return `<div class="order-card">
          <div class="order-header">
            <div>
              <div class="order-id">Order #${onum}</div>
              <div class="order-time">Completed ${escapeHtml(getTimeAgo(doneAt))}</div>
            </div>
            <span class="order-status ${statusInfo.className}">${escapeHtml(statusInfo.text)}</span>
          </div>
          <div class="order-details">
            <div class="restaurant-info">
              <div class="restaurant-name">${escapeHtml(order.business_name || 'Unknown Restaurant')}</div>
            </div>
            <div class="customer-info">
              <svg class="info-icon" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
              <span class="info-text">${customerName}</span>
            </div>
          </div>
          <div class="order-items"><div class="item-list">${items}</div></div>
          <div class="earnings-info">
            <div class="earnings-amount">Rs ${Number(order.delivery_fee || 0).toFixed(2)} (including tips)</div>
            <div class="time-info">Delivered</div>
          </div>
          <div class="order-actions">
            <button type="button" class="action-btn btn-secondary" onclick="window.location.href='view-details.php?order_id=${onum}'">View Details</button>
          </div>
        </div>`;
      })
      .join('');
  }

  let lastSnapshot = '';

  async function loadOrders() {
    const res = await fetch(API + '/orders.php');
    const data = await res.json();
    if (!data.success) {
      console.error(data.message || 'Failed to load orders');
      return;
    }
    const snap = JSON.stringify(data);
    if (snap !== lastSnapshot) {
      lastSnapshot = snap;
      renderActiveOrders(data.active || []);
      renderCompletedOrders(data.completed || []);
      if (toggleEl && data.meta) {
        const online = !!Number(data.meta.is_online);
        toggleEl.checked = online;
        if (toggleTextEl) {
          toggleTextEl.textContent = online ? 'Online' : 'Offline';
        }
      }
      checkActiveDelivery();
    }
  }

  function bindOnlineToggle() {
    if (!toggleEl) return;
    toggleEl.addEventListener('change', function () {
      const isOnline = this.checked;
      fetch(API + '/online.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ is_online: isOnline ? 1 : 0 }),
      })
        .then((response) => response.json())
        .then((data) => {
          if (data.success) {
            if (toggleTextEl) {
              toggleTextEl.textContent = isOnline ? 'Online' : 'Offline';
            }
            loadOrders();
          } else {
            this.checked = !isOnline;
            alert('Failed to update status');
          }
        })
        .catch(() => {
          this.checked = !isOnline;
          alert('Error updating status');
        });
    });
  }

  function checkActiveDelivery() {
    const activeDelivery = sessionStorage.getItem('activeDelivery');
    const notice = document.getElementById('activeDeliveryNotice');
    const activeOrdersContainer = document.getElementById('active-orders');
    if (!activeDelivery || !notice) return;

    fetch('check-active-delivery.php?order_id=' + encodeURIComponent(activeDelivery))
      .then((r) => r.json())
      .then((data) => {
        if (data.success && data.is_active) {
          notice.style.display = 'block';
          document.querySelectorAll('.action-btn.btn-primary').forEach((button) => {
            if (button.textContent.includes('Accept Order')) {
              button.disabled = true;
              button.style.opacity = '0.5';
              button.style.cursor = 'not-allowed';
              button.textContent = 'Delivery in Progress';
              button.onclick = function (e) {
                e.preventDefault();
                alert(
                  'You already have an active delivery in progress. Please complete your current delivery before accepting a new order.'
                );
              };
            }
          });
          if (activeOrdersContainer) {
            activeOrdersContainer.querySelectorAll('.order-card').forEach((card) => {
              card.style.opacity = '0.6';
              card.style.pointerEvents = 'none';
            });
          }
        } else {
          sessionStorage.removeItem('activeDelivery');
          sessionStorage.removeItem('deliveryStartTime');
          notice.style.display = 'none';
          if (activeOrdersContainer) {
            activeOrdersContainer.querySelectorAll('.order-card').forEach((card) => {
              card.style.opacity = '';
              card.style.pointerEvents = '';
            });
          }
        }
      })
      .catch(() => {
        sessionStorage.removeItem('activeDelivery');
        sessionStorage.removeItem('deliveryStartTime');
        notice.style.display = 'none';
      });
  }

  function startDelivery(orderId) {
    const activeDelivery = sessionStorage.getItem('activeDelivery');
    if (activeDelivery) {
      alert(
        'You already have an active delivery in progress. Please complete your current delivery before accepting a new order.'
      );
      return;
    }
    if (!confirm('Start delivery for Order #' + orderId + '?')) return;

    fetch(API + '/order-action.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ order_number: orderId, action: 'accept' }),
    })
      .then((r) => r.json())
      .then((data) => {
        if (data.success) {
          alert(
            'Order #' + orderId + ' accepted successfully! You cannot accept new orders until this delivery is completed.'
          );
          sessionStorage.setItem('activeDelivery', orderId);
          sessionStorage.setItem('deliveryStartTime', new Date().toISOString());
          window.location.href = 'delivery-in-progress.php?order_id=' + encodeURIComponent(orderId);
        } else {
          alert('Failed to accept order: ' + (data.message || 'Unknown error'));
        }
      })
      .catch(() => alert('An error occurred while accepting the order. Please try again.'));
  }

  function continueDelivery(orderId) {
    sessionStorage.setItem('activeDelivery', orderId);
    window.location.href = 'delivery-in-progress.php?order_id=' + encodeURIComponent(orderId);
  }

  function viewActiveDelivery() {
    const id = sessionStorage.getItem('activeDelivery');
    if (id) {
      window.location.href = 'delivery-in-progress.php?order_id=' + encodeURIComponent(id);
    } else {
      sessionStorage.removeItem('activeDelivery');
      sessionStorage.removeItem('deliveryStartTime');
      window.location.reload();
    }
  }

  window.HomePlateDriver = {
    startDelivery,
    continueDelivery,
    viewActiveDelivery,
    loadOrders,
  };

  window.addEventListener('DOMContentLoaded', function () {
    bindOnlineToggle();
    loadOrders();
    setInterval(loadOrders, 12000);
    checkActiveDelivery();
  });

  window.filterOrders = function (type) {
    const activeOrders = document.getElementById('active-orders');
    const completedOrders = document.getElementById('completed-orders');
    const tabs = document.querySelectorAll('.filter-tab');
    tabs.forEach((tab) => tab.classList.remove('active'));
    if (type === 'active') {
      activeOrders.style.display = 'flex';
      completedOrders.style.display = 'none';
      tabs[0].classList.add('active');
    } else {
      activeOrders.style.display = 'none';
      completedOrders.style.display = 'flex';
      tabs[1].classList.add('active');
    }
  };
})();
