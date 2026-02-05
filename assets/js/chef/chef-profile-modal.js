document.addEventListener('DOMContentLoaded', () =>{
    const profileInput = document.getElementById('add-profile-image');
    const profileContainer = document.querySelector('.profile-info-container');

    console.log('Profile container:', profileContainer);

    if(!profileContainer) {
        console.error('Profile container not found.');
        return;
    }

    const profileDataAttr = profileContainer.getAttribute('profile-data');
    console.log('Profile data attribute:', profileDataAttr);

    let cook_id = null; 
    try {
        const profileData = JSON.parse(profileDataAttr);
        cook_id = profileData.cook_id;
        console.log('Cook ID:', cook_id);
    } catch (e) {
        console.error('Failed to parse profile data:', e);
        console.error('Raw attribute value:', profileDataAttr);
        return;
    }

    if (!profileInput || !cook_id) {
        console.error('Profile input or cook Id not found.');
        return;
    }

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

        fetch('/homeplate/api/chef/handleProfile.php', {
            method: 'POST',
            body: formData            
        })
        .then(response => response.json())
        .then(data => {
            console.log('Server response:', data);
            if(data.status === 'success') {
                location.reload();

            }else {
                alert('Error uploading profile image: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('upload failed.');
        })
    });
});

const onlineToggle = document.getElementById('onlineToggle');
if(onlineToggle) {
    onlineToggle.addEventListener('change', () => {
        const isOnline = onlineToggle.checked;
        
        const formData = new FormData();
        formData.append('is_online', isOnline);

        fetch('/homeplate/api/chef/handleOnlineStatus.php', {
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