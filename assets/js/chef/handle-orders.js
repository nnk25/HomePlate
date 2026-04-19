
const tabs = document.querySelectorAll('.tab-button');
const all_content = document.querySelectorAll('.content');   
const tabParam = new URLSearchParams(window.location.search)



let currentPopupOrderData = null;
const statusToTabIndex = {
    pending: 0,
    preparing: 1,
    ready: 2,
    picked_up: 3,
    delivered: 4
};

tabs.forEach((tab, index) => {
    tab.addEventListener('click', () => {
        tabs.forEach(tab=>{tab.classList.remove('active')});
        tab.classList.add('active');

        all_content.forEach(content=>{content.classList.remove('active')});
        all_content[index].classList.add('active');
        const label = tab.textContent.trim().split(" ").join("").toLowerCase();
        if(label) {
            const newUrl = new URL(window.location);
            newUrl.searchParams.set('tab', label);
            window.history.pushState({}, '', newUrl);
        }
    })
    
})

if (tabParam.get("tab")) {
    const tab = document.getElementById(tabParam.get("tab") + "Tab").querySelector('.tab-button');
    if (tab) {
        console.log('Activating tab:', tab);
        tab.click();
    }
}

function showOrderPopup(element) {
    const orderData = JSON.parse(element.getAttribute('data-order'));
    currentPopupOrderData = orderData;
    const popupContent = document.getElementById('popup-content');

    let buttonsHTML = '';

    if (orderData.status === 'pending') {
        buttonsHTML = `
            <button type="button" class="order-btn prepare-btn" onclick="prepareOrder('${orderData.order_id}')">Start preparing</button>
        `;
    } else if (orderData.status === 'preparing') {
        buttonsHTML = `
            <button type="button" class="order-btn finish-btn" onclick="finishOrder('${orderData.order_id}')">Mark ready</button>
        `;
    } else if (orderData.status === 'ready') {
        buttonsHTML = `
            <div class="ready-for-pickup">Ready for pickup</div>
        `;
    } else if (orderData.status === 'picked_up') {
        buttonsHTML = `
            <div class="order-picked-up">Order picked up</div>
        `;
    } else if (orderData.status === 'delivered') {
        buttonsHTML = `
            <div class="order-completed">Order completed</div>
        `;
    }

    popupContent.innerHTML = `
        <div class="order-card-main-container">
            <div class="order-card-content">
                <div class="card-title-close-card">
                    <span class="card-title">Order Summary</span>
                    <button id="close-order-card" class="close-order-card" onclick="closeOrderPopup()">x</button>
                </div>
                <div class="order-id-customer-address">
                    <div class="order-id-customer">
                        <div class="customer-name-container">Customer
                            <div class="customer-name">${orderData.customer_name}</div>
                        </div>
                        <div class="order-id-container">Order ID
                            <div class="order-id">${orderData.order_id}</div>
                        </div>
                    </div>
                    <div class="delivery-address-container">Delivery Address
                        <div class="delivery-address">${orderData.customer_address}</div>
                    </div>
                </div>
                <div class="order-time-popup ${orderData.order_type === 'scheduled' ? 'scheduled' : 'one-time'}">
                    ${orderData.time_label || ''}
                </div>
                <div class="order-items-container">
                    <span class="order-items">Order items</span>
                    ${orderData.items.map(item=>`
                        <div class="order-item-quantity-price">
                            <img class="order-item-image" src='${item.image}' alt="">
                            <div class="popup-order-item">${item.name}</div>
                            <div class="quantity">x ${item.quantity}</div>
                            <div class="price">Rs. ${item.unit_price}</div>
                        </div>
                    
                    `).join('')}
                </div>
        
                <div class="order-total-values">
                    <div class="subquantity">
                        <div class="total-items">Total items</div>
                        <div class="total-items-value">${orderData.items.reduce((sum, item) => sum + parseInt(item.quantity), 0)}</div>
                    </div>
                    <div class="order-subtotal">
                        <div class="subtotal">Subtotal</div>
                        <div class="subtotal-value">Rs. ${orderData.items.reduce((sum, item) => sum + Number(item.unit_price), 0).toFixed(2)}</div>
                    </div>
                </div>
                <form method="POST" action="">
                    ${buttonsHTML}
                </form>
            </div>
        </div>
    `;
    document.getElementById('order-popup').classList.add('show');
}

function closeOrderPopup() {
    document.getElementById('order-popup').classList.remove('show');
    currentPopupOrderData = null;
}

function prepareOrder(orderId) {
    updateOrderStatus(orderId, 'prepare', 'Order moved to preparing.', currentPopupOrderData);
}

function finishOrder(orderId) {
    updateOrderStatus(orderId, 'finish', 'Order marked ready.', currentPopupOrderData);
}

function updateOrderStatus(orderId, action, message, popupOrderData = null) {
    const payload = new URLSearchParams();
    payload.append('orderId', String(orderId));
    payload.append('action', action);

    if (popupOrderData && popupOrderData.order_type === 'scheduled') {
        if (popupOrderData.deliver_date) {
            payload.append('deliverDate', popupOrderData.deliver_date);
        }
        if (popupOrderData.deliver_time) {
            payload.append('deliverTime', popupOrderData.deliver_time);
        }
        payload.append('orderType', 'scheduled');
    }

    fetch('../api/chef/handleChefOrderStatus.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: payload.toString()
    })
        .then(response => {
        if(!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.text();
    })
    .then(text => {
        console.log('Raw response:', text);
        
        try {
            const data = JSON.parse(text);
            console.log('Parsed data:', data);
            
            if(data.success === true) {
                closeOrderPopup();
                window.location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        } catch(e) {
            console.error('JSON parse failed:', e);
            console.error('Response text was:', text);
            alert('Server returned invalid response');
        }
    })
}

function applyOrderStatusUpdate(orderId, newStatus) {
    const orderCard = Array.from(document.querySelectorAll('.order')).find(card => {
        try {
            const orderData = JSON.parse(card.getAttribute('data-order'));
            return String(orderData.order_id) === String(orderId);
        } catch (error) {
            return false;
        }
    });

    if (!orderCard) {
        return;
    }

    let orderData;
    try {
        orderData = JSON.parse(orderCard.getAttribute('data-order'));
    } catch (error) {
        return;
    }

    const previousStatus = orderData.status;
    orderData.status = newStatus;
    orderCard.setAttribute('data-order', JSON.stringify(orderData));

    const targetTabIndex = statusToTabIndex[newStatus];
    const currentTabIndex = Array.from(all_content).findIndex(content => content.classList.contains('active'));

    if (typeof targetTabIndex === 'number' && currentTabIndex !== -1) {
        const statusMessageMap = {
            pending: '<div class="no-pending-orders no-orders"> No pending orders</div>',
            preparing: '<div class="no-preparing-orders no-orders"> No preparing orders</div>',
            ready: '<div class="no-ready-orders no-orders"> No Orders Ready</div>',
            picked_up: '<div class="no-pickedup-orders no-orders"> No picked up orders</div>',
            delivered: '<div class="no-delivered-orders no-orders"> No delivered orders</div>'
        };
        const targetContent = all_content[targetTabIndex];

        if (targetContent) {
            if (currentTabIndex === targetTabIndex) {
                updateNoOrdersMessage(targetContent);
                updateOrderCountBadge(previousStatus, newStatus);
            } else {
                const movingCard = orderCard;
                movingCard.remove();
                const targetPlaceholder = targetContent.querySelector('.no-orders');

                if (targetPlaceholder) {
                    targetContent.insertBefore(movingCard, targetPlaceholder);
                    targetPlaceholder.remove();
                } else {
                    targetContent.appendChild(movingCard);
                }

                refreshNoOrdersMessages(statusMessageMap);
                updateOrderCountBadge(previousStatus, newStatus);
            }
        }
    }
}

function updateOrderCountBadge(previousStatus, newStatus) {
    const badges = Array.from(document.querySelectorAll('.order-count-notify'));
    const previousIndex = statusToTabIndex[previousStatus];
    const newIndex = statusToTabIndex[newStatus];

    if (typeof previousIndex === 'number' && badges[previousIndex]) {
        const previousCount = parseInt(badges[previousIndex].textContent.trim(), 10) || 0;
        badges[previousIndex].textContent = Math.max(0, previousCount - 1);
    }

    if (typeof newIndex === 'number' && badges[newIndex]) {
        const newCount = parseInt(badges[newIndex].textContent.trim(), 10) || 0;
        badges[newIndex].textContent = newCount + 1;
    }

    updateOrderCountBadges();
}

function updateNoOrdersMessage(contentElement) {
    const hasOrderCards = contentElement.querySelectorAll('.order').length > 0;
    const existingMessage = contentElement.querySelector('.no-orders');

    if (hasOrderCards && existingMessage) {
        existingMessage.remove();
    }
}

function refreshNoOrdersMessages(statusMessageMap = {}) {
    all_content.forEach(contentElement => {
        const hasOrderCards = contentElement.querySelectorAll('.order').length > 0;
        const existingMessage = contentElement.querySelector('.no-orders');

        if (hasOrderCards) {
            if (existingMessage) {
                existingMessage.remove();
            }
            return;
        }

        if (!existingMessage) {
            const contentIndex = Array.from(all_content).indexOf(contentElement);
            const messageKeys = Object.keys(statusMessageMap);
            const fallbackMessage = '<div class="no-orders">No orders found</div>';

            if (messageKeys[contentIndex]) {
                contentElement.innerHTML = statusMessageMap[messageKeys[contentIndex]];
            } else {
                contentElement.innerHTML = fallbackMessage;
            }
        }
    });
}

//close popup when clicking outside    

window.addEventListener('click', function(event) {
    const modal = document.getElementById('order-popup');
    if(event.target === modal) {
        modal.classList.remove('show');
    }
});

// show order count notification on pending tab

function updateOrderCountBadges() {
    const orderCountElements = document.querySelectorAll('.order-count-notify');
    
    orderCountElements.forEach(badge => {
        const orderCount = parseInt(badge.textContent.trim());
        
        if(orderCount > 0) {
            badge.style.display = 'flex';
        } else {
            badge.style.display = 'none';
        }
    });
}

// Initialize badges on page load
updateOrderCountBadges();
