// Edit Setting - open modal and populate with data
function editSetting(key) {
    const modal = document.getElementById('editSettingModal');
    const form = modal.querySelector('form');

    // Reset form
    form.reset();

    // Set the setting key
    form.querySelector('input[name="setting_key"]').value = key;

    // Find the row with this setting to get current values
    const rows = document.querySelectorAll('tbody tr');
    rows.forEach(row => {
        const keyCell = row.querySelector('td:nth-child(2)');
        if (keyCell && keyCell.textContent.trim() === key) {
            const valueCell = row.querySelector('td:nth-child(3)');
            const descCell  = row.querySelector('td:nth-child(4)');

            // Use raw DB value (not the formatted display string like 'Rs. 50.00')
            const rawValue = valueCell.dataset.raw !== undefined ? valueCell.dataset.raw : valueCell.textContent.trim();
            form.querySelector('input[name="setting_value"]').value = rawValue;
            form.querySelector('textarea[name="description"]').value = descCell.textContent.trim();
        }
    });

    modal.style.display = 'block';
}

// Save Setting via AJAX
function saveSetting(event) {
    event.preventDefault();

    const form = document.querySelector('#editSettingModal form');
    const formdata = new FormData();

    formdata.append('action', 'update_setting');
    formdata.append('setting_key', form.querySelector('input[name="setting_key"]').value);
    formdata.append('setting_value', form.querySelector('input[name="setting_value"]').value);

    fetch('handle/handle-settings.php', {
        method: 'POST',
        body: formdata
    })
        .then(response => response.json())
        .then(data => {
            if (data.ok) {
                alert(data.message);
                closeModal('editSettingModal');
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred. Please try again.');
        });
}

// Close Modal
function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

// Close modal when clicking outside
window.onclick = function (event) {
    if (event.target.classList.contains('modal')) {
        event.target.style.display = 'none';
    }
}
