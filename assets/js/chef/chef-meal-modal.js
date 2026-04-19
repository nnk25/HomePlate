var APP_BASE_PATH = (window.APP_CONFIG && window.APP_CONFIG.basePath) ? window.APP_CONFIG.basePath : '/homeplate';
var appPath = (path) => `${APP_BASE_PATH}${path.startsWith('/') ? path : '/' + path}`;

let current_meal_id = null;
let isSaving = false;
let initialAvailabilityDays = [];

// const NO_PREPARE_TIME_LABEL = 'No prepare start time set';

function formatPrepareTimeDisplay(value) {
    if (!value || typeof value !== 'string') return value;
    const parts = value.trim().split(':');
    if (parts.length < 2) return value.trim();
    const h = parts[0].padStart(2, '0');
    const m = parts[1].padStart(2, '0');
    return `${h}:${m}`;
}

function showChefMealModal (element) {
    
    const mealModal = document.querySelector(".meal-modal-main-container");
    const mealData = JSON.parse(element.getAttribute('meal-data'));

    mealModal.classList.add('show');
    current_meal_id = mealData.meal_id;

    document.querySelector('.modal-meal-image').src = appPath('/uploads/meal_images/') + mealData.imageUrl;
    document.querySelector('.modal-meal-name').textContent = mealData.name;
    document.querySelector('.modal-meal-description').textContent = mealData.description;
    document.querySelector('.modal-meal-price').textContent= mealData.price;
    document.querySelector('.modal-meal-rating').textContent= mealData.rating;
    document.querySelector('.modal-meal-daily-limit').textContent= mealData.daily_limit ? mealData.daily_limit : 'No daily limit';
    // document.querySelector('.modal-meal-prepare-start-time').textContent = mealData.prepare_start_time
    //     ? formatPrepareTimeDisplay(mealData.prepare_start_time)
    //     : NO_PREPARE_TIME_LABEL;

    const availabilityDays = Array.isArray(mealData.available_days) ? mealData.available_days : [];
    const checkboxes = document.querySelectorAll('.day-checkbox');

    checkboxes.forEach(checkbox => {
        checkbox.checked = availabilityDays.includes(checkbox.value); 
    });


    const reviewsContainer = document.querySelector('.meal-reviews-container');

        // Build reviews HTML from mealData.reviews array
    let reviewsHTML = '';
    if (mealData.reviews && mealData.reviews.length > 0) {
        mealData.reviews.forEach(review => {
            fetch(`${APP_BASE_PATH}/api/chef/handleMealReviewer.php?reviewer_id=${review.reviewer_id}`)
                .then(response => response.json())
                .then(data => {
                    const reviewerName = data.status === 'success' ? data.reviewer_name : 'Anonymous';

                    reviewsHTML += `
                        <div class="modal-meal-review-box">
                            <div class="reviewer-info">
                                <div>
                                    <span class="reviewer-name">${reviewerName}</span>
                                    <span class="review-rating">${review.rating || 0}⭐</span>
                                </div>
                                <span class="review-date">${review.created_at || ''}</span>
                            </div>
                            <div class="review-text">${review.review_text || ''}</div>
                        </div>
                    `; 
                    reviewsContainer.innerHTML = reviewsHTML;
                })
        });
    } else {
        reviewsHTML = '<p>No reviews yet.</p>';
        reviewsContainer.innerHTML = reviewsHTML;
    }

    const toggle = document.getElementById('onlineToggle');
    if(toggle) {
        toggle.checked = String(mealData.is_active) === '1';
    }


}

function closeChefMealModal() {
    const mealModal = document.querySelector(".meal-modal-main-container");
    mealModal.classList.remove('show');
}

window.addEventListener('click', function(event) {
    const mealModal = this.document.querySelector(".meal-modal-main-container");
    if(event.target === mealModal) {
        mealModal.classList.remove('show');
        this.location.reload();
    }
});

document.addEventListener('click', function (e) {
    if (e.target.classList.contains('modal-edit-meal')) {
        const fieldBox = e.target.closest('.editable-field');
        startInlineEdit(fieldBox);
    }
});

// Save availability days on change

document.addEventListener('change', function(e){
    if(e.target.classList.contains('day-checkbox')) {
        const selectedDays = Array.from(document.querySelectorAll('.day-checkbox'))
            .filter(checkbox => checkbox.checked)
            .map(checkbox => checkbox.value);

        // convert to lowercase
        const selectedDaysLower = selectedDays.map(day => day.toLowerCase());

        fetch(appPath('/api/chef/handleMealEdit.php'), {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({
                meal_id: current_meal_id,
                field: 'available_days',
                value: JSON.stringify(selectedDaysLower)
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.status !== 'success') {
                alert('Failed to update availability days: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(error => {
            alert('Error updating availability days: ' + error);
        })
    }
})

function startInlineEdit(fieldBox) {
    if (fieldBox.querySelector('input, textarea')) return; // Already editing
    
    const textElement = fieldBox.querySelector('.text');
    const currentValue = textElement.textContent;
    const fieldType = fieldBox.getAttribute('data-type');
    const fieldName = fieldBox.getAttribute('data-field');
    console.log('fieldName', fieldName);
    console.log('fieldType', fieldType);
    
    let inputElement;
    
    if (fieldType === 'textarea') {
        inputElement = document.createElement('textarea');
        inputElement.rows = 4;
    } else {
        inputElement = document.createElement('input');
        inputElement.type = fieldType;
    }

    inputElement.value = currentValue;
    
    inputElement.className = 'inline-edit-input';
    
    // Replace text with input
    textElement.style.display = 'none';
    fieldBox.insertBefore(inputElement, textElement);
    inputElement.focus();
    inputElement.select();
    
    inputElement.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            if (fieldType === 'textarea' || fieldType === 'text' || fieldType === 'number') {
                e.preventDefault();
                saveEdit(fieldBox, inputElement, textElement, fieldName);
            }
        } else if (e.key === 'Escape') {
            cancelEdit(inputElement, textElement);
        }
    });
    
        // Handle click outside to CANCEL
    setTimeout(() => {
        document.addEventListener('click', handleClickOutside);
        
    }, 100);
    
    function handleClickOutside(e) {
        if (!fieldBox.contains(e.target)) {
            cancelEdit(inputElement, textElement);
            document.removeEventListener('click', handleClickOutside);
        }
    }
    
    // Store the handler so we can remove it
    inputElement.clickOutsideHandler = handleClickOutside;

}

function saveEdit(fieldBox, inputElement, textElement, fieldName) {
    if (isSaving) return;
    
    const newValue = inputElement.value.trim();
    
    if (newValue === '') {
        alert('Field cannot be empty');
        inputElement.focus();
        return;
    }
    
    // Remove click outside listener
    if (inputElement.clickOutsideHandler) {
        document.removeEventListener('click', inputElement.clickOutsideHandler);
    }
    
    isSaving = true;

    console.log({
        meal_id: current_meal_id,
        field: fieldName,
        value: newValue
    })
    
    // Send to server
    fetch(appPath('/api/chef/handleMealEdit.php'), {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            meal_id: current_meal_id,
            field: fieldName,
            value: newValue
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            textElement.textContent = newValue;
            textElement.style.display = '';
            inputElement.remove();
        } else {
            alert('Failed to update: ' + (data.message || 'Unknown error'));
        }
    })
    .catch(error => {
        alert('Error updating field: ' + error);
        console.error('Error:', error);
    })
    .finally(() => {
        isSaving = false;
    });
}

function cancelEdit(inputElement, textElement) {
    // Remove click outside listener
    if (inputElement.clickOutsideHandler) {
        document.removeEventListener('click', inputElement.clickOutsideHandler);
    }
    
    textElement.style.display = '';
    inputElement.remove(); 
}

//Acitve toggle

document.addEventListener('change', function (e) {
    if (e.target.id === 'onlineToggle') {
        const isActive = e.target.checked ? 1 : 0;

        fetch(appPath('/api/chef/handleMealEdit.php'), {
            method: 'POST',
            headers: {
                'Content-Type' : 'application/json'
            },
            body: JSON.stringify({
                meal_id: current_meal_id,
                field: 'is_active',
                value: isActive
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.status !== 'success') {
                alert('Failed to update meal status: ' + (data.message || 'Unknown error'));
                e.target.checked = !e.target.checked;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error updating meal status: ' + error);
            e.target.checked = !e.target.checked;
        });
        
    }
});


// Delete Meal

document.addEventListener('click', function (e) {
    if (e.target.classList.contains('delete-meal')) {
        console.log('current_meal_id', current_meal_id);
        const confirmDelete = confirm('Are you sure you want to delete this meal? This action cannot be undone.');
        if (!confirmDelete) return;

        fetch(appPath('/api/chef/handleMealDelete.php'), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                meal_id: current_meal_id
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                alert('Meal deleted successfully.');
                closeChefMealModal();
                location.reload();
            } else {
                alert('Failed to delete meal: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(error => {
            alert('Error deleting meal: ' + error);
            console.error('Error:', error);
        })
    }
});


// Create Meal

//Show image preview

const input = document.getElementById("image-input");
const preview = document.getElementById("preview");
const placeholder = document.getElementById("file-upload-placeholder");

input.addEventListener("change", function () {
    const file = this.files[0];

    if (file) {
        const reader = new FileReader();

        reader.onload = function (e) {
            preview.src = e.target.result;
            preview.hidden = false;
            placeholder.style.display = "none";
        };

        reader.readAsDataURL(file);
    }
});

//Change meal image
document.addEventListener('change', function(e) {
    if (e.target.id === 'edit-meal-image-input' && e.target.files[0]) {
        const file = e.target.files[0];

        if(!file.type.startsWith('image/')) {
            alert('Please select a valid image file.');
            return;
        }

        const formData = new FormData();
        formData.append('meal_id', current_meal_id);
        formData.append('image', file);

        fetch(appPath('/api/chef/handleMealEdit.php'), {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if(data.status === 'success') {
                alert('Meal image updated successfully.');
                document.querySelector('.modal-meal-image').src = appPath('/uploads/meal_images/') + data.newImageUrl + '?t=' + new Date().getTime();
                document.getElementById('edit-meal-image-input').value = '';
            } else {
                alert('Failed to update meal image: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(error => {
            alert('Error: ' + error);
        });
    }
});

document.addEventListener('click', function (e) {
    
    if(e.target.classList.contains('add-meal-button')) {
        const hygieneData = JSON.parse(e.target.getAttribute('hygiene-data'));
        const hygieneStatus = hygieneData.hygiene_status;
        if(hygieneStatus === 'approved') {
            const addMealContainer = document.querySelector('.add-meal-main-container');
            addMealContainer.classList.add('show');
        } else if (hygieneStatus === 'pending') {
            alert('Your hygiene inspection is still pending. You cannot add meals until it is approved.');
        } else if (hygieneStatus === 'rejected') {
            alert('Your hygiene inspection has been rejected. You cannot add meals until it is approved.');
        } else if (hygieneStatus === 'expired') {
            alert('Your hygiene inspection has expired. You cannot add meals until it is approved.');
        } else if (hygieneStatus === 'null') {
            alert('You have not submitted a hygiene inspection report. Please submit one to add meals.');
        }
    }
});


    const addMealForm = document.getElementById('add-meal-form');

    if(addMealForm) {
        
        addMealForm.addEventListener('submit', function (e) {
            if(window.Validator){
                if(!window.Validator.validateForm(addMealForm)){
                    e.preventDefault();
                    return;
                }
            }
            e.preventDefault();

            const imageInput = addMealForm.querySelector('#image-input');
            const imageFile = imageInput && imageInput.files ? imageInput.files[0] : null;
            const maxImageSize = 2 * 1024 * 1024;
            const priceInput = addMealForm.querySelector('#price');
            const dailyLimitInput = addMealForm.querySelector('#daily-limit');

            const priceValue = Number(priceInput ? priceInput.value : 0);
            if (!Number.isFinite(priceValue) || priceValue <= 0) {
                alert('Price must be greater than 0.');
                if (priceInput) priceInput.focus();
                return;
            }

            const dailyLimitValue = Number(dailyLimitInput ? dailyLimitInput.value : 0);
            if (!Number.isInteger(dailyLimitValue) || dailyLimitValue <= 0) {
                alert('Daily limit must be a positive whole number.');
                if (dailyLimitInput) dailyLimitInput.focus();
                return;
            }

            if (imageFile && imageFile.size > maxImageSize) {
                alert('Meal image must be 2 MB or smaller.');
                return;
            }

            const formData = new FormData(addMealForm);
    
            fetch(appPath('/api/chef/handleMealCreate.php'), {
                method: 'POST',
                body: formData
            })
            .then(async (response) => {
                const raw = await response.text();
                let data;

                try {
                    data = JSON.parse(raw);
                } catch (parseError) {
                    const message = raw.trim().startsWith('<')
                        ? 'Server returned HTML instead of JSON. Please try again.'
                        : 'Invalid server response.';
                    throw new Error(message);
                }

                if (!response.ok) {
                    throw new Error(data.message || 'Failed to create meal.');
                }

                return data;
            })
            .then(data => {
                if (data.status === 'success') {
                    // alert('Meal created successfully.');
                    const addMealContainer = document.querySelector('.add-meal-main-container');
                    addMealContainer.classList.remove('show');
                    location.reload();
                } else {
                    alert('Failed to create meal: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error creating meal: ' + (error.message || error));
            });
        });
    }

    window.addEventListener('click', function(event) {
        const addMealContainer = this.document.querySelector(".add-meal-main-container");
        if(event.target === addMealContainer) {
            addMealContainer.classList.remove('show');
        }
    })
