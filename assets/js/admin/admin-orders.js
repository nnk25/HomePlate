function viewOrderDetails(orderId) {
    const modal = document.getElementById('orderDetailsModal');
    modal.style.display = 'block';

    // Show loading state
    document.querySelector('.modal-body').innerHTML = '<div style="text-align: center; padding: 40px;">Loading order details...</div>';

    // Fetch order details
    const formdata = new FormData();
    formdata.append('action', 'get_details');
    formdata.append('order_id', orderId);

    fetch('handle/handle-order.php', {
        method: 'POST',
        body: formdata
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                populateOrderModal(data.data);
            } else {
                document.querySelector('.modal-body').innerHTML = '<div style="text-align: center; padding: 40px; color: red;">Error: ' + (data.message || 'Failed to load order details') + '</div>';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            document.querySelector('.modal-body').innerHTML = '<div style="text-align: center; padding: 40px; color: red;">An error occurred while loading order details.</div>';
        });
}

function populateOrderModal(order) {
    // Update modal title
    document.querySelector('.modal-title').textContent = 'Order Details - #' + order.order_number;

    // Build full address
    let fullAddress = order.address_line1;
    if (order.address_line2) fullAddress += ', ' + order.address_line2;
    fullAddress += ', ' + order.city + ', ' + order.state + ' ' + order.postal_code;

    // Build status badge
    const paymentBadge = order.is_paid == 1 ?
        '<span class="status-badge payment-paid">Paid</span>' :
        '<span class="status-badge payment-unpaid">Unpaid</span>';

    // Build order items table
    let itemsHtml = '';
    if (order.items && order.items.length > 0) {
        order.items.forEach(item => {
            itemsHtml += `
                <tr>
                    <td>${item.meal_name || 'N/A'}</td>
                    <td>${item.quantity}</td>
                    <td>Rs. ${parseFloat(item.unit_price).toFixed(2)}</td>
                    <td>Rs. ${parseFloat(item.subtotal).toFixed(2)}</td>
                </tr>
            `;
        });
    } else {
        itemsHtml = '<tr><td colspan="4" style="text-align: center;">No items found</td></tr>';
    }

    // Build status history timeline
    let timelineHtml = '';
    if (order.status_history && order.status_history.length > 0) {
        order.status_history.forEach(history => {
            const statusText = history.status.charAt(0).toUpperCase() + history.status.slice(1).replace('_', ' ');
            const dateTime = new Date(history.created_at).toLocaleString();
            timelineHtml += `
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content">
                        <div class="timeline-status">${statusText}</div>
                        <div class="timeline-time">${dateTime}</div>
                        ${history.notes ? '<div class="timeline-notes">' + history.notes + '</div>' : ''}
                    </div>
                </div>
            `;
        });
    } else {
        timelineHtml = '<p>No status history available</p>';
    }

    // Build delivery section only if delivery agent is assigned
    let deliverySection = '';
    if (order.delivery_first_name) {
        deliverySection = `
            <div class="detail-section">
                <h4>Delivery Information</h4>
                <div class="detail-item">
                    <span class="detail-label">Agent:</span>
                    <span class="detail-value">${order.delivery_first_name} ${order.delivery_last_name || ''}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Phone:</span>
                    <span class="detail-value">${order.delivery_phone || 'N/A'}</span>
                </div>
            </div>
        `;
    }

    // Populate modal body
    document.querySelector('.modal-body').innerHTML = `
        <div class="order-details">
            <!-- Customer Details -->
            <div class="detail-section">
                <h4>Customer Information</h4>
                <div class="detail-item">
                    <span class="detail-label">Name:</span>
                    <span class="detail-value">${order.customer_first_name} ${order.customer_last_name || ''}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Email:</span>
                    <span class="detail-value">${order.customer_email || 'N/A'}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Phone:</span>
                    <span class="detail-value">${order.customer_phone || 'N/A'}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Address:</span>
                    <span class="detail-value">${fullAddress}</span>
                </div>
            </div>

            <!-- Cook Details -->
            <div class="detail-section">
                <h4>Cook Information</h4>
                <div class="detail-item">
                    <span class="detail-label">Business Name:</span>
                    <span class="detail-value">${order.cook_business_name || 'N/A'}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Contact:</span>
                    <span class="detail-value">${order.cook_email || 'N/A'}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Phone:</span>
                    <span class="detail-value">${order.cook_phone || 'N/A'}</span>
                </div>
            </div>

            <!-- Delivery Details (only if assigned) -->
            ${deliverySection}

            <!-- Payment Details -->
            <div class="detail-section">
                <h4>Payment Information</h4>
                <div class="detail-item">
                    <span class="detail-label">Method:</span>
                    <span class="detail-value">${order.payment_method.charAt(0).toUpperCase() + order.payment_method.slice(1)}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Status:</span>
                    <span class="detail-value">${paymentBadge}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Subtotal:</span>
                    <span class="detail-value">Rs. ${parseFloat(order.subtotal).toFixed(2)}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Delivery Fee:</span>
                    <span class="detail-value">Rs. ${parseFloat(order.delivery_fee).toFixed(2)}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label"><strong>Total:</strong></span>
                    <span class="detail-value"><strong>Rs. ${parseFloat(order.total_amount).toFixed(2)}</strong></span>
                </div>
            </div>

            <!-- Order Items -->
            <div class="detail-section items-section">
                <h4>Order Items</h4>
                <table class="items-table">
                    <thead>
                        <tr>
                            <th>Meal Name</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${itemsHtml}
                    </tbody>
                </table>
                ${order.special_instructions ? `
                <div class="detail-item" style="margin-top: 15px;">
                    <span class="detail-label">Special Instructions:</span>
                    <span class="detail-value">${order.special_instructions}</span>
                </div>
                ` : ''}
            </div>

            <!-- Status History -->
            <div class="detail-section status-history">
                <h4>Status History</h4>
                <div class="timeline">
                    ${timelineHtml}
                </div>
            </div>
        </div>
    `;
}

function closeModal() {
    document.getElementById('orderDetailsModal').style.display = 'none';
}

// Close modal when clicking outside
window.onclick = function (event) {
    const modal = document.getElementById('orderDetailsModal');
    if (event.target == modal) {
        modal.style.display = 'none';
    }
}

window.cancelOrder = async function(orderId) {
    if (await customConfirm('Are you sure you want to cancel this order?')) {
        const formdata = new FormData();
        formdata.append('action', 'cancel');
        formdata.append('order_id', orderId);
        fetch('handle/handle-order.php', {
            method: 'POST',
            body: formdata
        })
            .then(response => response.json())
            .then(data => {
                if (data.ok) {
                    alert(data.message);
                    window.performReload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
            });
    }
}
