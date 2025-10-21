let currentAction = null;

function showSection(sectionId, linkElement) {
    const sections = document.querySelectorAll('.content-section');
    sections.forEach(section => section.classList.remove('active'));
    document.getElementById(sectionId).classList.add('active');
    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => link.classList.remove('active'));
    linkElement.classList.add('active');
    if (window.innerWidth <= 768) closeSidebar();
}

function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.querySelector('.sidebar-overlay');
    sidebar.classList.toggle('open');
    overlay.classList.toggle('active');
}

function closeSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.querySelector('.sidebar-overlay');
    sidebar.classList.remove('open');
    overlay.classList.remove('active');
}

function changePhoto() {
    alert('Photo upload functionality would be implemented here');
}

function toggleSwitch(element) {
    element.classList.toggle('active');
    const isDefault = element.previousElementSibling;
    isDefault.value = element.classList.contains('active') ? '1' : '0';
}

function addNewAddress() {
    form = document.getElementById('addressForm');
    form.reset();
    form.style.display = 'block';
    form.querySelector("input[type='submit']").name = "add_address";
}

function addNewPayment() {
    alert('Add new payment method form would open here');
}

function changePassword() {
    const password = prompt("Enter your new password:");
    const confirmPassword = prompt("Confirm your new password:");
    if((password == confirmPassword) && (password.trim() != "" && confirmPassword.trim() != "" && password != null && confirmPassword != null)) {
        fetch(`handleSettingsForms.php`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `change_password=change&new_password=${encodeURIComponent(password)}&confirm_password=${encodeURIComponent(confirmPassword)}`
        }).then(response => {if(response.ok) {
            alert("Password changed successfully!");
        }}
        )
    } else {
        alert("Passwords do not match. Please try again.");
    }
    
}

function confirmDelete(type, id) {
    let textContent;
    switch (type) {
        case 'address':
            textContent = 'Are you sure you want to delete this address?';
            var choice = confirm(textContent);
            if(choice) {
                fetch(`handleSettingsForms.php`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `delete_address=delete&address_id=${id}`
                }).then(response => {if(response.ok) {
                    location.reload();
                }
            })
            }
            break;
        case 'payment':
            textContent = 'Are you sure you want to delete this payment method?';
            break;
        case 'account':
            textContent = 'Are you sure you want to delete your account? This cannot be undone.';
            choice = confirm(textContent);
            if(choice) {
                fetch(`handleSettingsForms.php`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `delete_account=delete`
                }).then(response => {if(response.ok) {
                    location.reload();
                }
            })
            }
            break;
        }
}



function edit(type, node) {
    switch(type) {
        case 'address':
            renderForm('address', node);    
            break;
        case 'payment':
            alert('Edit payment method form would open here');
            break;
    }
}

function renderForm(type, node) {
    let form;
    switch(type) {
        case 'address':
            const addrList = document.querySelector(".address-list").querySelectorAll(".address-card");
            addrList.forEach(element => {
                console.log(element)
                element.style.display = "flex";
            });

            form = document.getElementById('addressForm');
            form.style.display = 'block';
            form.querySelector("input[type='submit']").name = "update_address";
            const addressId = node.getAttribute('data-id');
            const addrLine1 = node.getAttribute('data-line1');
            const addrLine2 = node.getAttribute('data-line2');
            const city = node.getAttribute('data-city');
            const state = node.getAttribute('data-state');
            const postalCode = node.getAttribute('data-postal');
            const country = node.getAttribute('data-country');
            const isDefault = node.getAttribute('data-isdefault');
            formElements = form.elements;
            formElements['address_id'].value = addressId;
            formElements['addr_line_1'].value = addrLine1;
            formElements['addr_line_2'].value = addrLine2;
            formElements['city'].value = city;
            formElements['state'].value = state;
            formElements['postal_code'].value = postalCode;
            formElements['country'].value = country;
            formElements['is_default'].value = isDefault;
            if (isDefault === '1') {
                document.querySelector("div[name='default_switch']").classList.add('active');
            } else {
                document.querySelector("div[name='default_switch']").classList.remove('active');
            }
            node.parentElement.style.display = "none";
            window.scrollTo({
                top: 0,
                left: 0,
                behavior: "smooth"
              });
            break;
    }
}

function discardChange(type) {
    switch(type) {
        case 'address':
            const form = document.getElementById('addressForm');
            form.style.display = 'none';
            const addrList = document.querySelector(".address-list").querySelectorAll(".address-card");
            addrList.forEach(element => {
                element.style.display = "block";
            });
            break;
    }

}

function closeModal() {
    document.getElementById('confirmModal').classList.remove('active');
    currentAction = null;
}

function confirmAction() {
    if (currentAction) {
        alert(`${currentAction} deleted successfully!`);
        closeModal();
    }
}