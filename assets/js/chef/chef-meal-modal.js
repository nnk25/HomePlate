let current_meal_id = null;
let isSaving = false;


function showChefMealModal (element) {
    const mealModal = document.querySelector(".meal-modal-main-container");
    const mealData = JSON.parse(element.getAttribute('meal-data'));

    mealModal.classList.add('show');
    current_meal_id = mealData.meal_id;

    document.querySelector('.modal-meal-name').textContent = mealData.name;
    document.querySelector('.modal-meal-description').textContent = mealData.description;
    document.querySelector('.modal-meal-price').textContent= mealData.price;
    document.querySelector('.modal-meal-rating').textContent= mealData.rating;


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

function startInlineEdit(fieldBox) {
    if (fieldBox.querySelector('input, textarea')) return; // Already editing
    
    const textElement = fieldBox.querySelector('.text');
    const currentValue = textElement.textContent;
    const fieldType = fieldBox.getAttribute('data-type');
    const fieldName = fieldBox.getAttribute('data-field');
    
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
    
    // Handle Enter key (except for textarea)
    inputElement.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            if (fieldType === 'textarea' || fieldType === 'text') {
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
    
    // Send to server
    fetch('/homeplate/api/chef/handleMealEdit.php', {
        method: 'POST',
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

document.addEventListener('click', function (e) {
    if (e.target.classList.contains('delete-meal')) {
        const confirmDelete = confirm('Are you sure you want to delete this meal? This action cannot be undone.');
        if (!confirmDelete) return;

        fetch('/homeplate/api/chef/handleMealDelete.php', {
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
            }
        })
        .catch(error => {
            alert('Error deleting meal: ' + error);
            console.error('Error:', error);
        })
    }
});