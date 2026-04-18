const MESSAGE_INTERVAL = 2000

let globalData = {
    orderNumber: null,
    userId: null,
    lastActiveNode: null
}

const url = new URL(window.location);
const searchParams = new URLSearchParams(window.location.search);
const orderNumberParam = searchParams.get('orderNumber');
const userIdParam = searchParams.get('userId');
if (orderNumberParam) {
    const orderNode = document.querySelector(`.message-item[data-order-number="${orderNumberParam}"]`);
    if (orderNode) {
        loadOrderRoles(orderNumberParam, orderNode);
        if (userIdParam) {
            loadMessages(orderNumberParam, userIdParam);
        }
    }
}


setInterval(() => loadMessages(globalData.orderNumber, globalData.userId), MESSAGE_INTERVAL);

function loadOrderRoles(orderNumber, node) {
    fetch('../api/handleMessage.php',
        {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(
                {
                    action: 'getOrderRoles',
                    orderNumber: orderNumber,
                }
            )
        }
    ).then(res => res.json())
        .then(data => {
            if (!data.data || !data.data[0]) {
                alert("Order not found.");
                return;
            }
            const container = document.querySelector(".container")
            container.querySelector(".message-input")?.remove();
            const range = document.createRange();
            const frag = range.createContextualFragment(`<div class="message-input"><input type="text" id="messageInput" placeholder="Enter message"><select onchange=loadMessages("${orderNumber}",this.value) id="orderNumbers"></select><button onclick=prepareMessage("${orderNumber}")>Send</button></div>`);
            container.appendChild(frag);
            const messageArea = document.querySelector(".message-area")
            const select = document.getElementById("orderNumbers");
            select.innerHTML = ''
            const clientRole = messageArea.dataset.clientType
            const normalizedClientRole = clientRole === 'delivery_agent' ? 'driver' : clientRole
            const roles = [
                { role: 'customer', label: 'Customer', id: data.data[0].customer_id },
                { role: 'chef', label: 'Chef', id: data.data[0].cook_id },
                { role: 'driver', label: 'Delivery', id: data.data[0].delivery_agent_id }
            ]
            roles.forEach(roleInfo => {
                if (roleInfo.id && roleInfo.role !== normalizedClientRole) {
                    const option = document.createElement("option");
                    option.value = roleInfo.id;
                    option.textContent = roleInfo.label;
                    select.appendChild(option);
                }
            });
            
            url.searchParams.set('orderNumber', orderNumber);
            window.history.replaceState({}, '', url);
            globalData.orderNumber = orderNumber;
            if(userIdParam) select.value = userIdParam;
            loadMessages(orderNumber, select.value);
            globalData.lastActiveNode?.classList.remove("active");
            node.classList.add("active");
            node.scrollIntoView({ behavior: 'smooth', block: 'center' });
            globalData.lastActiveNode = node;
            const input = document.getElementById("messageInput")
            input.addEventListener('keydown', (e) => {
                if (e.key === "Enter") {
                    prepareMessage(orderNumber)
                }
            })

        })
}

function loadMessages(orderNumber, userId) {
    if (orderNumber && userId) {
        fetch('../api/handleMessage.php',
            {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(
                    {
                        action: 'getAllMessages',
                        orderNumber: orderNumber,
                        userId: userId
                    }
                )
            })
            .then((res) => res.json())
            .then(data => renderMessages(data.data))
        url.searchParams.set('userId', userId);
        window.history.replaceState({}, '', url);
        globalData.userId = userId

    }
}

function handleInput(orderNumber, event) {
    console.log(event)
}

function renderMessages(chats) {
    const messageArea = document.querySelector(".message-area")

    const clientId = messageArea.dataset.clientId;
    chats.length ? messageArea.innerHTML = '' : messageArea.innerHTML = '<p class="error-message">No messages found.</p>';
    chats.forEach(chat => {
        let row = document.createElement("div");
        row.classList.add("message-row");
        if (chat.sender_id != clientId) {
            row.classList.add("received")
            row.innerHTML = '<img src="../assets/img/icons/user.png" alt="" height="40px" width="40px">'
        }
        let bubble = document.createElement("span");
        bubble.classList.add("message-bubble");
        bubble.textContent = chat.message_text
        row.appendChild(bubble)
        messageArea.appendChild(row)
    });
}

function prepareMessage(orderNumber) {

    const userId = document.getElementById("orderNumbers").value;
    const messageText = document.getElementById("messageInput").value;
    if (messageText.trim() === '') {
        alert("Message cannot be empty.");
        return;
    }
    sendMessage(orderNumber, userId, messageText);
    document.getElementById("messageInput").value = '';
}

function sendMessage(orderNumber, userId, messageText) {
    fetch('../api/handleMessage.php',
        {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(
                {
                    action: 'sendMessage',
                    orderId: orderNumber,
                    receiverId: userId,
                    content: messageText
                }
            )
        }
    ).then(res => res.json())
        .then(data => {
            if (data.success) {
                loadMessages(orderNumber, userId);
            } else {
                alert("Failed to send message.");
            }
        })
}