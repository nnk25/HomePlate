
const tabs = document.querySelectorAll('.tab-button');
const all_content = document.querySelectorAll('.content');    

tabs.forEach((tab, index) => {
    tab.addEventListener('click', () => {
        tabs.forEach(tab=>{tab.classList.remove('active')});
        tab.classList.add('active');

        all_content.forEach(content=>{content.classList.remove('active')});
        all_content[index].classList.add('active');
    })
    
})

function showOrderPopup(element) {
    const orderData = JSON.parse(element.getAttribute('data-order'));
    const popupContent = document.getElementById('popup-content');

    let buttonsHTML = '';

    if (orderData.status === 'pending') {
        buttonsHTML = `
            <button type="button" class="order-btn accept-btn" onclick="acceptOrder('${orderData.order_id}')">Accept Order</button>
            <button type="button" class="order-btn reject-btn" onclick="rejectOrder('${orderData.order_id}')">Reject Order</button>
        `;
    } else if (orderData.status === 'confirmed') {
        buttonsHTML = `
            <button type="button" class="order-btn prepare-btn" onclick="prepareOrder('${orderData.order_id}')">Prepare Meal</button>
        `;
    } else if (orderData.status === 'preparing') {
        buttonsHTML = `
            <button type="button" class="order-btn finish-btn" onclick="finishOrder('${orderData.order_id}')">Finish Meal</button>
        `;
    } else if (orderData.status === 'ready') {
        buttonsHTML = `
            <button type="button" class="order-btn deliver-btn" onclick="deliverOrder('${orderData.order_id}')">Mark Delivered</button>
        `;
    } else if (orderData.status === 'delivered') {
        buttonsHTML = `
            <div class="order-completed">Order Completed</div>
        `;
    } else if (orderData.status === 'cancelled') {
        buttonsHTML = `
            <div class="order-rejected">Order Rejected</div>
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
                        <div class="delivery-address">134/A, 2nd lane, Kurunegala</div>
                    </div>
                </div>
        
                <div class="order-items-container">
                    <span class="order-items">Order items</span>
                    ${orderData.items.map(item=>`
                        <div class="order-item-quantity-price">
                            <img class="order-item-image" src="../uploads/meals/mashed-potatoes.jpg" alt="">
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
                        <div class="subtotal-value">Rs. ${orderData.items.reduce((sum, item) => sum + parseInt(item.unit_price), 0)}</div>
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
}

function acceptOrder(orderId) {
    updateOrderStatus(orderId, 'accept', 'Order accepted successfully');
}

function rejectOrder(orderId) {
    updateOrderStatus(orderId, 'reject', 'Order rejected successfully');
}

function prepareOrder(orderId) {
    updateOrderStatus(orderId, 'prepare', 'Preparing meal...')
}

function finishOrder(orderId) {
    updateOrderStatus(orderId, 'finish', 'Meal finished and ready')
}

function deliverOrder(orderId) {
    updateOrderStatus(orderId, 'deliver', 'Order delivered successfully');
}

function cancelOrder(orderId) {
    console.log('Cancel order:', orderId);
    // Add your API call here
}

function updateOrderStatus(orderId, action, message) {
    fetch('order_management.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: 'orderId=' + encodeURIComponent(orderId) + '&action=' + encodeURIComponent(action)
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
                alert(message);
                closeOrderPopup();
                location.reload();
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
