(function () {
    // Modal creation functions
    function createAddMealModal() {
        var modal = document.createElement('div');
        modal.id = 'addMealModal';
        modal.className = 'modal';
        modal.style.cssText = 'display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.5);';

        // Get categories and cooks for dropdowns
        var categoryOptions = '';
        var cookOptions = '';

        // We'll populate these via AJAX or inline PHP
        fetch('handle/handle-meals.php?action=get-form-data')
            .then(r => r.json())
            .then(data => {
                if (data.categories) {
                    data.categories.forEach(cat => {
                        categoryOptions += `<option value="${cat.id}">${cat.name}</option>`;
                    });
                }
                if (data.cooks) {
                    data.cooks.forEach(cook => {
                        cookOptions += `<option value="${cook.id}">${cook.first_name} ${cook.last_name}</option>`;
                    });
                }

                modal.querySelector('#add-meal-category').innerHTML = categoryOptions;
                modal.querySelector('#add-meal-cook').innerHTML = cookOptions;
            });

        modal.innerHTML = `
            <div class="modal-content" style="background-color: #fefefe; margin: 3% auto; padding: 0; border-radius: 8px; width: 90%; max-width: 700px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); max-height: 90vh; overflow-y: auto;">
                <div class="modal-header" style="padding: 20px; border-bottom: 1px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; background: white; z-index: 10;">
                    <h2 class="modal-title" style="margin: 0; font-size: 1.5rem; font-weight: 600; color: #111827;">Add New Meal</h2>
                    <button type="button" class="modal-close" onclick="closeAddMealModal()" style="background: none; border: none; font-size: 28px; font-weight: bold; color: #9ca3af; cursor: pointer; padding: 0; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center;">&times;</button>
                </div>
                <form id="addMealForm" style="padding: 20px;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div class="form-group" style="margin-bottom: 16px;">
                            <label style="display: block; margin-bottom: 6px; font-weight: 500; color: #374151; font-size: 0.9rem;">Meal Name *</label>
                            <input type="text" name="name" required style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box;">
                        </div>
                        <div class="form-group" style="margin-bottom: 16px;">
                            <label style="display: block; margin-bottom: 6px; font-weight: 500; color: #374151; font-size: 0.9rem;">Category *</label>
                            <select name="category_id" id="add-meal-category" required style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box;">
                                <option value="">Select Category</option>
                            </select>
                        </div>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div class="form-group" style="margin-bottom: 16px;">
                            <label style="display: block; margin-bottom: 6px; font-weight: 500; color: #374151; font-size: 0.9rem;">Cook *</label>
                            <select name="cook_id" id="add-meal-cook" required style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box;">
                                <option value="">Select Cook</option>
                            </select>
                        </div>
                        <div class="form-group" style="margin-bottom: 16px;">
                            <label style="display: block; margin-bottom: 6px; font-weight: 500; color: #374151; font-size: 0.9rem;">Price (Rs.) *</label>
                            <input type="number" name="price" step="0.01" min="0.01" required style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box;">
                        </div>
                    </div>
                    <div class="form-group" style="margin-bottom: 16px;">
                        <label style="display: block; margin-bottom: 6px; font-weight: 500; color: #374151; font-size: 0.9rem;">Description</label>
                        <textarea name="description" rows="3" style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box; resize: vertical;"></textarea>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px;">
                        <div class="form-group" style="margin-bottom: 16px;">
                            <label style="display: block; margin-bottom: 6px; font-weight: 500; color: #374151; font-size: 0.9rem;">Prep Time (min) *</label>
                            <input type="number" name="prep_time" min="1" required style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box;">
                        </div>
                        <div class="form-group" style="margin-bottom: 16px;">
                            <label style="display: block; margin-bottom: 6px; font-weight: 500; color: #374151; font-size: 0.9rem;">Daily Limit</label>
                            <input type="number" name="daily_limit" min="0" style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box;">
                        </div>
                    </div>
                    <div class="modal-actions" style="display: flex; justify-content: flex-end; gap: 10px; padding-top: 15px; border-top: 1px solid #e5e7eb; position: sticky; bottom: 0; background: white; margin: 0 -20px -20px; padding: 15px 20px;">
                        <button type="button" class="btn-secondary" onclick="closeAddMealModal()" style="padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-size: 0.95rem; font-weight: 500; background-color: #f3f4f6; color: #374151;">Cancel</button>
                        <button type="submit" class="btn-primary" style="padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-size: 0.95rem; font-weight: 500; background-color: #3BB44A; color: white;">Add Meal</button>
                    </div>
                </form>
            </div>
        `;
        document.body.appendChild(modal);
        return modal;
    }

    function createEditMealModal() {
        var modal = document.createElement('div');
        modal.id = 'editMealModal';
        modal.className = 'modal';
        modal.style.cssText = 'display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.5);';
        modal.innerHTML = `
            <div class="modal-content" style="background-color: #fefefe; margin: 3% auto; padding: 0; border-radius: 8px; width: 90%; max-width: 700px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); max-height: 90vh; overflow-y: auto;">
                <div class="modal-header" style="padding: 20px; border-bottom: 1px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; background: white; z-index: 10;">
                    <h2 class="modal-title" style="margin: 0; font-size: 1.5rem; font-weight: 600; color: #111827;">Edit Meal</h2>
                    <button type="button" class="modal-close" onclick="closeEditMealModal()" style="background: none; border: none; font-size: 28px; font-weight: bold; color: #9ca3af; cursor: pointer; padding: 0; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center;">&times;</button>
                </div>
                <form id="editMealForm" style="padding: 20px;">
                    <input type="hidden" name="id" id="edit-meal-id">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div class="form-group" style="margin-bottom: 16px;">
                            <label style="display: block; margin-bottom: 6px; font-weight: 500; color: #374151; font-size: 0.9rem;">Meal Name *</label>
                            <input type="text" name="name" id="edit-meal-name" required style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box;">
                        </div>
                        <div class="form-group" style="margin-bottom: 16px;">
                            <label style="display: block; margin-bottom: 6px; font-weight: 500; color: #374151; font-size: 0.9rem;">Price (Rs.) *</label>
                            <input type="number" name="price" id="edit-meal-price" step="0.01" min="0.01" required style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box;">
                        </div>
                    </div>
                    <div class="form-group" style="margin-bottom: 16px;">
                        <label style="display: block; margin-bottom: 6px; font-weight: 500; color: #374151; font-size: 0.9rem;">Description</label>
                        <textarea name="description" id="edit-meal-description" rows="3" style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box; resize: vertical;"></textarea>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div class="form-group" style="margin-bottom: 16px;">
                            <label style="display: block; margin-bottom: 6px; font-weight: 500; color: #374151; font-size: 0.9rem;">Prep Time (min) *</label>
                            <input type="number" name="prep_time" id="edit-meal-prep-time" min="1" required style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box;">
                        </div>
                        <div class="form-group" style="margin-bottom: 16px;">
                            <label style="display: block; margin-bottom: 6px; font-weight: 500; color: #374151; font-size: 0.9rem;">Daily Limit</label>
                            <input type="number" name="daily_limit" id="edit-meal-daily-limit" min="0" style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box;">
                        </div>
                    </div>
                    <input type="hidden" name="category_id" id="edit-meal-category">
                    <input type="hidden" name="cook_id" id="edit-meal-cook">
                    <div class="modal-actions" style="display: flex; justify-content: flex-end; gap: 10px; padding-top: 15px; border-top: 1px solid #e5e7eb;">
                        <button type="button" class="btn-secondary" onclick="closeEditMealModal()" style="padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-size: 0.95rem; font-weight: 500; background-color: #f3f4f6; color: #374151;">Cancel</button>
                        <button type="submit" class="btn-primary" style="padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-size: 0.95rem; font-weight: 500; background-color: #3BB44A; color: white;">Save Changes</button>
                    </div>
                </form>
            </div>
        `;
        document.body.appendChild(modal);
        return modal;
    }

    function createFeaturedModal() {
        var modal = document.createElement('div');
        modal.id = 'featuredMealModal';
        modal.className = 'modal';
        modal.style.cssText = 'display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.5);';
        modal.innerHTML = `
            <div class="modal-content" style="background-color: #fefefe; margin: 10% auto; padding: 0; border-radius: 8px; width: 90%; max-width: 500px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                <div class="modal-header" style="padding: 20px; border-bottom: 1px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center;">
                    <h2 class="modal-title" style="margin: 0; font-size: 1.5rem; font-weight: 600; color: #111827;">⭐ Set as Featured Meal</h2>
                    <button type="button" class="modal-close" onclick="closeFeaturedModal()" style="background: none; border: none; font-size: 28px; font-weight: bold; color: #9ca3af; cursor: pointer; padding: 0; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center;">&times;</button>
                </div>
                <form id="featuredMealForm" style="padding: 20px;">
                    <input type="hidden" name="id" id="featured-meal-id">
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 12px; font-weight: 500; color: #374151; font-size: 0.95rem;">Featured Duration:</label>
                        <div style="display: flex; flex-direction: column; gap: 12px;">
                            <label style="display: flex; align-items: center; cursor: pointer;">
                                <input type="radio" name="duration_type" value="indefinite" checked style="margin-right: 8px; width: 18px; height: 18px; cursor: pointer;">
                                <span>Featured indefinitely</span>
                            </label>
                            <label style="display: flex; align-items: center; cursor: pointer;">
                                <input type="radio" name="duration_type" value="until_date" style="margin-right: 8px; width: 18px; height: 18px; cursor: pointer;">
                                <span>Featured until specific date</span>
                            </label>
                        </div>
                    </div>
                    <div class="form-group" id="date-selector" style="margin-bottom: 20px; display: none;">
                        <label style="display: block; margin-bottom: 6px; font-weight: 500; color: #374151; font-size: 0.9rem;">Featured Until:</label>
                        <input type="datetime-local" name="featured_until" id="featured-until-date" style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box;">
                    </div>
                    <div class="modal-actions" style="display: flex; justify-content: flex-end; gap: 10px; padding-top: 15px; border-top: 1px solid #e5e7eb;">
                        <button type="button" class="btn-secondary" onclick="closeFeaturedModal()" style="padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-size: 0.95rem; font-weight: 500; background-color: #f3f4f6; color: #374151;">Cancel</button>
                        <button type="submit" class="btn-primary" style="padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-size: 0.95rem; font-weight: 500; background-color: #FFB800; color: white;">⭐ Set Featured</button>
                    </div>
                </form>
            </div>
        `;
        document.body.appendChild(modal);

        // Add event listener for radio buttons
        modal.querySelectorAll('input[name="duration_type"]').forEach(radio => {
            radio.addEventListener('change', function () {
                var dateSelector = document.getElementById('date-selector');
                if (this.value === 'until_date') {
                    dateSelector.style.display = 'block';
                } else {
                    dateSelector.style.display = 'none';
                }
            });
        });

        return modal;
    }

    // Open/Close modal functions
    window.openAddMealModal = function () {
        var modal = document.getElementById('addMealModal') || createAddMealModal();
        var form = document.getElementById('addMealForm');
        if (form) form.reset();
        modal.style.display = 'block';

        // Setup form submit handler
        form.onsubmit = function (e) {
            e.preventDefault();
            var formData = new FormData(form);
            formData.append('action', 'create');

            fetch('handle/handle-meals.php', {
                method: 'POST',
                body: formData,
                credentials: 'same-origin'
            })
                .then(res => res.json().catch(() => ({ ok: false, errors: ['Invalid JSON'] })))
                .then(data => {
                    if (!data || data.ok !== true) {
                        alert((data && data.errors && data.errors.join('\n')) || 'Failed to create meal');
                        return;
                    }
                    alert('Meal created successfully!');
                    closeAddMealModal();
                    window.performReload();
                })
                .catch(err => alert('Request failed: ' + err.message));
        };
    };

    window.closeAddMealModal = function () {
        var modal = document.getElementById('addMealModal');
        if (modal) modal.style.display = 'none';
    };

    window.openEditMealModal = function (mealData) {
        var modal = document.getElementById('editMealModal') || createEditMealModal();

        // Populate form
        document.getElementById('edit-meal-id').value = mealData.id;
        document.getElementById('edit-meal-name').value = mealData.name;
        document.getElementById('edit-meal-description').value = mealData.description || '';
        document.getElementById('edit-meal-price').value = mealData.price;
        document.getElementById('edit-meal-prep-time').value = mealData.prep_time;
        document.getElementById('edit-meal-daily-limit').value = mealData.daily_limit || '';
        document.getElementById('edit-meal-category').value = mealData.category_id;
        document.getElementById('edit-meal-cook').value = mealData.cook_id;

        modal.style.display = 'block';

        // Setup form submit handler
        var form = document.getElementById('editMealForm');
        form.onsubmit = function (e) {
            e.preventDefault();
            var formData = new FormData(form);
            formData.append('action', 'edit');

            fetch('handle/handle-meals.php', {
                method: 'POST',
                body: formData,
                credentials: 'same-origin'
            })
                .then(res => res.json().catch(() => ({ ok: false, errors: ['Invalid JSON'] })))
                .then(data => {
                    if (!data || data.ok !== true) {
                        alert((data && data.errors && data.errors.join('\n')) || 'Failed to update meal');
                        return;
                    }
                    alert('Meal updated successfully!');
                    closeEditMealModal();
                    window.performReload();
                })
                .catch(err => alert('Request failed: ' + err.message));
        };
    };

    window.closeEditMealModal = function () {
        var modal = document.getElementById('editMealModal');
        if (modal) modal.style.display = 'none';
    };

    window.openFeaturedModal = function (mealId) {
        var modal = document.getElementById('featuredMealModal') || createFeaturedModal();
        document.getElementById('featured-meal-id').value = mealId;
        modal.style.display = 'block';

        // Setup form submit handler
        var form = document.getElementById('featuredMealForm');
        form.onsubmit = function (e) {
            e.preventDefault();
            var formData = new FormData(form);
            var durationType = formData.get('duration_type');
            var featuredUntil = durationType === 'until_date' ? formData.get('featured_until') : null;

            var fd = new FormData();
            fd.append('action', 'set_featured');
            fd.append('id', formData.get('id'));
            fd.append('is_featured', '1');
            if (featuredUntil) {
                fd.append('featured_until', featuredUntil);
            }

            fetch('handle/handle-meals.php', {
                method: 'POST',
                body: fd,
                credentials: 'same-origin'
            })
                .then(res => res.json().catch(() => ({ ok: false, errors: ['Invalid JSON'] })))
                .then(data => {
                    if (!data || data.ok !== true) {
                        alert((data && data.errors && data.errors.join('\n')) || 'Failed to set meal as featured');
                        return;
                    }
                    alert('Meal set as featured successfully!');
                    closeFeaturedModal();
                    window.performReload();
                })
                .catch(err => alert('Request failed: ' + err.message));
        };
    };

    window.closeFeaturedModal = function () {
        var modal = document.getElementById('featuredMealModal');
        if (modal) modal.style.display = 'none';
    };

    // Event listeners
    document.addEventListener('DOMContentLoaded', function () {
        // Add Meal button
        var addBtn = document.getElementById('btnAddMeal');
        if (addBtn) {
            addBtn.addEventListener('click', openAddMealModal);
        }

        // Table action buttons
        // Table action buttons and badges
        document.addEventListener('click', async function (e) {
            var t = e.target;
            // Check if clicking inside a badge (in case of nested span) or the badge itself
            var badge = t.closest('.status-toggle-btn') || t.closest('.featured-toggle-btn');

            if (badge) {
                var tr = badge.closest('tr');
                if (!tr) return;
                var mealId = tr.dataset.mealId || badge.dataset.id; // Use data-id from badge if available

                // Toggle Active Badge
                if (badge.classList.contains('status-toggle-btn')) {
                    var currentActive = badge.getAttribute('data-active');
                    // Explicitly evaluate truthiness based on string values
                    var newStatus = (currentActive === '1' || currentActive === 'true' || currentActive === 1) ? 0 : 1;

                    // Optional: Visual feedback before reload
                    badge.style.opacity = '0.5';
                    badge.style.pointerEvents = 'none';

                    var fd = new FormData();
                    fd.append('action', 'toggle_active');
                    fd.append('id', mealId);
                    fd.append('is_active', newStatus);

                    fetch('handle/handle-meals.php', {
                        method: 'POST',
                        body: fd,
                        credentials: 'same-origin'
                    })
                        .then(res => res.json())
                        .then(data => {
                            if (data.ok) {
                                window.performReload();
                            } else {
                                alert((data.errors && data.errors.join('\n')) || 'Failed to update meal status');
                                badge.style.opacity = '1';
                                badge.style.pointerEvents = 'auto';
                            }
                        })
                        .catch(err => {
                            alert('Request failed: ' + err.message);
                            badge.style.opacity = '1';
                            badge.style.pointerEvents = 'auto';
                        });
                }

                // Featured Badge
                if (badge.classList.contains('featured-toggle-btn')) {
                    var isFeatured = parseInt(badge.dataset.featured);

                    if (isFeatured) {
                        // Remove from featured
                        if (!await customConfirm('Remove this meal from featured?')) return;
                        badge.style.opacity = '0.5';
                        badge.style.pointerEvents = 'none';

                        var fd = new FormData();
                        fd.append('action', 'set_featured');
                        fd.append('id', mealId);
                        fd.append('is_featured', '0');

                        fetch('handle/handle-meals.php', {
                            method: 'POST',
                            body: fd,
                            credentials: 'same-origin'
                        })
                            .then(res => res.json())
                            .then(data => {
                                if (data.ok) {
                                    window.performReload();
                                } else {
                                    alert((data.errors && data.errors.join('\n')) || 'Failed to remove meal from featured');
                                    badge.style.opacity = '1';
                                    badge.style.pointerEvents = 'auto';
                                }
                            })
                            .catch(err => {
                                alert('Request failed: ' + err.message);
                                badge.style.opacity = '1';
                                badge.style.pointerEvents = 'auto';
                            });
                    } else {
                        // Set as featured - open modal
                        openFeaturedModal(mealId);
                    }
                }
                return; // Handled badge click
            }

            // Standard buttons (Edit/Delete)
            if (!t.classList) return;
            var tr = t.closest('tr');
            if (!tr) return;
            var mealId = tr.dataset.mealId;

            // Edit button
            if (t.classList.contains('btn-edit')) {
                // Fetch meal data
                fetch(`handle/handle-meals.php?action=get&id=${mealId}`)
                    .then(res => res.json())
                    .then(data => {
                        if (data.ok && data.data) {
                            openEditMealModal(data.data);
                        } else {
                            alert('Error loading meal data');
                        }
                    })
                    .catch(err => alert('Request failed: ' + err.message));
            }

            // Delete button
            if (t.classList.contains('btn-delete')) {
                if (!await customConfirm('Delete this meal?')) return;
                t.disabled = true;

                var fd = new FormData();
                fd.append('action', 'delete');
                fd.append('id', mealId);

                fetch('handle/handle-meals.php', {
                    method: 'POST',
                    body: fd,
                    credentials: 'same-origin'
                })
                    .then(res => res.json())
                    .then(data => {
                        if (data.ok) {
                            tr.remove();
                        } else {
                            alert((data.errors && data.errors.join('\n')) || 'Failed to delete meal');
                            t.disabled = false;
                        }
                    })
                    .catch(err => {
                        alert('Request failed: ' + err.message);
                        t.disabled = false;
                    });
            }
        });
    });
})();
