function createDeliveryAgent() {
    event.preventDefault();

    const formdata = new FormData();
    formdata.append('action', 'create');
    formdata.append('first_name', document.getElementById('first_name').value);
    formdata.append('last_name', document.getElementById('last_name').value);
    formdata.append('email', document.getElementById('email').value);
    formdata.append('phone', document.getElementById('phone').value);
    formdata.append('profile_image', document.getElementById('profile_image').value);
    formdata.append('password', document.getElementById('password').value);
    formdata.append('Confirm_password', document.getElementById('Confirm_password').value);

    fetch('handle-deliveries.php', {
        method: 'POST',
        body: formdata
    })
        .then(response => response.json())
        .then(data => {
            console.log("Server response:", data);
            if (data.ok) {
                alert(data.message);
                closeModal('addModal');
                location.reload();
            } else {
                alert('Error: ' + (data.errors ? data.errors.join(', ') : 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred. Please try again.');
        });
}

function openEditModal(id) {
    // Fetch driver data
    fetch(`handle-deliveries.php?action=get&id=${id}`)
        .then(response => response.json())
        .then(data => {
            if (data.ok && data.data) {
                const driver = data.data;
                const form = document.getElementById('editDeliveryForm');

                form.querySelector('input[name="id"]').value = driver.id;
                form.querySelector('input[name="first_name"]').value = driver.first_name || '';
                form.querySelector('input[name="last_name"]').value = driver.last_name || '';
                form.querySelector('input[name="phone"]').value = driver.phone || '';
                form.querySelector('input[name="total_deliveries"]').value = driver.total_deliveries || 0;
                form.querySelector('input[name="rating"]').value = driver.rating_average || 0;
                form.querySelector('input[name="balance"]').value = driver.account_balance || 0;

                document.getElementById('editModal').style.display = 'block';
            } else {
                alert('Error loading delivery agent data');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while loading data');
        });
}

function editDeliveryAgent() {
    event.preventDefault();

    const form = document.getElementById('editDeliveryForm');
    const formdata = new FormData();

    formdata.append('action', 'edit');
    formdata.append('id', form.querySelector('input[name="id"]').value);
    formdata.append('first_name', form.querySelector('input[name="first_name"]').value);
    formdata.append('last_name', form.querySelector('input[name="last_name"]').value);
    formdata.append('phone', form.querySelector('input[name="phone"]').value);
    formdata.append('total_deliveries', form.querySelector('input[name="total_deliveries"]').value);
    formdata.append('rating', form.querySelector('input[name="rating"]').value);
    formdata.append('balance', form.querySelector('input[name="balance"]').value);

    fetch('handle-deliveries.php', {
        method: 'POST',
        body: formdata
    })
        .then(response => response.json())
        .then(data => {
            console.log("Server response:", data);
            if (data.ok) {
                alert(data.message);
                closeModal('editModal');
                location.reload();
            } else {
                alert('Error: ' + (data.errors ? data.errors.join(', ') : 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred. Please try again.');
        });
}

function deleteDeliveryAgent() {
    const id = document.getElementById('delete_id').value;

    const formdata = new FormData();
    formdata.append('action', 'delete');
    formdata.append('id', id);

    fetch('handle-deliveries.php', {
        method: 'POST',
        body: formdata
    })
        .then(response => response.json())
        .then(data => {
            console.log("Server response:", data);
            if (data.ok) {
                alert(data.message);
                closeModal('deleteModal');
                location.reload();
            } else {
                alert('Error: ' + (data.errors ? data.errors.join(', ') : 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred. Please try again.');
        });
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}
