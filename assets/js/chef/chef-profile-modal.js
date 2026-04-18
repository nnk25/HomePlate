const APP_BASE_PATH = (window.APP_CONFIG && window.APP_CONFIG.basePath) ? window.APP_CONFIG.basePath : '/homeplate';
const appPath = (path) => `${APP_BASE_PATH}${path.startsWith('/') ? path : '/' + path}`;

const hygieneReportUpload = document.getElementById('hygiene-report-upload');
const hygieneReportReUpload = document.getElementById('hygiene-report-reupload');
const profileContainer = document.querySelector('.profile-info-container');
const profileDataAttr = profileContainer.getAttribute('profile-data');
const profileData = JSON.parse(profileDataAttr);
const editProfileButton = document.getElementById('edit-profile-button');
const editProfileModal = document.getElementById('edit-profile');
let isSaving = false;


document.addEventListener('DOMContentLoaded', () =>{
    const profileInput = document.getElementById('add-profile-image');
    const coverInput = document.getElementById('add-profile-cover-image');
    const removeProfileImageBtn = document.getElementById('remove-profile-image-btn');
    const removeCoverImageBtn = document.getElementById('remove-cover-image-btn');

    if(!profileContainer) {
        console.error('Profile container not found.');
        return;
    }

    let cook_id = null;
    try {
        cook_id = profileData.cook_id;
    } catch (e) {
        console.error('Failed to parse profile data:', e);
        return;
    }

    if (!cook_id) {
        console.error('Cook id not found.');
        return;
    }

    if (profileInput) {
        profileInput.addEventListener('change', () => {
            const file = profileInput.files[0];
            if (!file) return;

            if(!file.type.startsWith('image/')) {
                alert('Please select a valid image file.');
                return;
            }

            const formData = new FormData();
            formData.append('cook_id', cook_id);
            formData.append('profile_image', file);

            fetch(appPath('/api/chef/handleProfile.php'), {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if(data.status === 'success') {
                    location.reload();
                } else {
                    alert('Error uploading profile image: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('upload failed.');
            });
        });
    }

    if (removeProfileImageBtn) {
        removeProfileImageBtn.addEventListener('click', () => {            

            const formData = new FormData();
            formData.append('action', 'remove_profile_image');

            fetch(appPath('/api/chef/handleProfile.php'), {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    location.reload();
                } else {
                    alert('Error removing profile image: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to remove profile image.');
            });
        });
    }

    if (coverInput) {
        coverInput.addEventListener('change', () => {
            const file = coverInput.files[0];
            if (!file) return;

            if (!file.type.startsWith('image/')) {
                alert('Please select a valid image file.');
                coverInput.value = '';
                return;
            }

            const formData = new FormData();
            formData.append('cover_image', file);

            fetch(appPath('/api/chef/handleCoverImage.php'), {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    location.reload();
                } else {
                    alert('Error uploading cover image: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Cover upload failed.');
            })
            .finally(() => {
                coverInput.value = '';
            });
        });
    }

    if (removeCoverImageBtn) {
        removeCoverImageBtn.addEventListener('click', () => {

            const formData = new FormData();
            formData.append('action', 'remove_cover_image');

            fetch(appPath('/api/chef/handleCoverImage.php'), {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    location.reload();
                } else {
                    alert('Error removing cover image: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to remove cover image.');
            });
        });
    }
});

const onlineToggle = document.getElementById('onlineToggle');
if(onlineToggle) {
    onlineToggle.addEventListener('change', () => {
        const isOnline = onlineToggle.checked;
        
        const formData = new FormData();
        formData.append('is_online', isOnline);

        fetch(appPath('/api/chef/handleOnlineStatus.php'), {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            console.log('Online status response:', data);
            if(data.status !== 'success') {
                alert('Error updating online status: ' + data.message);
                onlineToggle.checked = !isOnline;
            }else {
                const statusText = document.querySelector('.online-status-text');
                if(statusText) {
                    statusText.textContent = isOnline ? 'Online' : 'Offline';
                    statusText.classList.remove('online', 'offline');
                    statusText.classList.add(isOnline ? 'online' : 'offline');
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to update online status.');
            onlineToggle.checked = !isOnline;
        });
    });
}

const handleHygieneUpload = (inputElement) => {
    if(!inputElement) return;

    inputElement.addEventListener('change', () => {
        const file = inputElement.files[0];
        if (!file) {
            alert('No file selected.');
            return;
        }
        
        if(file.type !== 'application/pdf') {
            alert('Please select a valid PDF file.');
            return;
        }
        
        const formData = new FormData();
        formData.append('hygiene_report', file);
        formData.append('cook_id', profileData.cook_id);
        
        fetch(appPath('/api/chef/handleHygieneUpload.php'), {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            console.log('Hygiene report upload response:', data);
            if(data.status === 'success') {
                alert('Hygiene report uploaded successfully.');
                location.reload();
            } else {
                alert('Error uploading hygiene report: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to upload hygiene report.');
        });
    });
}

handleHygieneUpload(document.getElementById('hygiene-report-upload'));
handleHygieneUpload(document.getElementById('hygiene-report-reupload'));

editProfileButton.addEventListener('click', () => {
    editProfileModal.classList.add('show');

    document.querySelector('.edit-first-name').textContent = profileData.first_name || '';
    document.querySelector('.edit-last-name').textContent = profileData.last_name || '';
    document.querySelector('.edit-kitchen-name').textContent = profileData.kitchen_name || '';
    document.querySelector('.edit-address').textContent = profileData.address || '';
    document.querySelector('.edit-bio').textContent = profileData.bio || '';


});

window.addEventListener('click', (event) => {
    if(event.target === editProfileModal) {
        editProfileModal.classList.remove('show');
        this.location.reload();
    }
    
});

document.addEventListener('click', function(event) {
    if (event.target.classList.contains('edit-profile-edit-icon') || event.target.classList.contains('edit-profile-edit-icon-textarea')) {
        const fieldBox = event.target.closest('.editable-field');
        startInlineEdit(fieldBox);
    }
});

function startInlineEdit(fieldBox) {
    if(fieldBox.querySelector('input, textarea')) return;

    const textElement = fieldBox.querySelector('.text');
    const currentValue = textElement.textContent;
    const fieldType = fieldBox.getAttribute('data-type');
    const fieldName = fieldBox.getAttribute('data-field');

    let inputElement;
    if(fieldType === 'text') {
        inputElement = document.createElement('input');
        inputElement.type = 'text';
    } else if(fieldType === 'textarea') {
        inputElement = document.createElement('textarea');
        inputElement.rows = 4;
    }

    inputElement.value = currentValue;
    inputElement.className = 'inline-edit-input';

    // Replace text with input
    textElement.style.display = 'none';
    fieldBox.insertBefore(inputElement, textElement);
    inputElement.focus();
    inputElement.select();

    inputElement.addEventListener('keydown', function(event) {
        if(event.key === 'Enter') {
            if(fieldType === 'textarea' || fieldType === 'text' ) {
                event.preventDefault();
                saveEdit(fieldBox, inputElement, textElement, fieldName);
            }
        }else if (event.key === 'Escape') {
            event.preventDefault();
            cancelEdit(inputElement, textElement);
        }
    });

    // Handle click outside to cancel edit
    
    setTimeout(() => {
        document.addEventListener('click', handleClickOutside);
    }, 100);
    
    function handleClickOutside(event) {
        if (!fieldBox.contains(event.target)) {
            cancelEdit(inputElement, textElement);
            document.removeEventListener('click', handleClickOutside);
        }
    }

    // Store the handler so we can remove it later
    inputElement.clickOutsideHandler = handleClickOutside;

}

function saveEdit(fieldBox, inputElement, textElement, fieldName) {
    if(isSaving) return;

    const newValue = inputElement.value.trim();

    if(newValue === '') {
        alert('Value cannot be empty.');
        return;
    }

    //remove click outside listener
    if(inputElement.clickOutsideHandler) {
        document.removeEventListener('click', inputElement.clickOutsideHandler);
    }

    isSaving = true;

    //send to server 
    fetch(appPath('/api/chef/handleProfileEdit.php'), {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            cook_id: profileData.cook_id,
            field: fieldName,
            value: newValue
        })
    })
    .then(response => response.json())
    .then(data => {
        if(data.success === true) {
            textElement.textContent = newValue;
            textElement.style.display = '';
            inputElement.remove();
        } else {
            alert('Error saving changes: ' + data.message);
            inputElement.style.display = '';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to save changes.');
    })
    .finally(() => {
        isSaving = false;
    });
}

function cancelEdit(inputElement, textElement) {
    //remove click outside listener
    if(inputElement.clickOutsideHandler) {
        document.removeEventListener('click', inputElement.clickOutsideHandler);
    }

    textElement.style.display = '';
    inputElement.remove();
}