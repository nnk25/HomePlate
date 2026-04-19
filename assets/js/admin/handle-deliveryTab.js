(function () {
  document.addEventListener('DOMContentLoaded', function () {

    document.addEventListener('click', function (e) {
      var t = e.target;
      if (!t || !t.classList) return;
      var deliveryTab = t.closest('#delivery');
      if (!deliveryTab) return;

      // Add Delivery Agent button
      if (t.id === 'btn-add-delivery' || (t.textContent && t.textContent.trim() === 'Add Delivery Agent')) {
        openAddDeliveryModal();
        return;
      }

      // Edit button - open modal
      if (t.classList.contains('btn-edit')) {
        var tr = t.closest('tr');
        if (!tr) return;
        var id = t.getAttribute('data-user-id') || (tr.children[0] ? tr.children[0].textContent.trim() : '');
        if (!id) return;

        // Get current values from table
        var firstName = tr.children[2].textContent.trim();
        var email = tr.children[3].textContent.trim();
        var phone = tr.children[4].textContent.trim();
        var totalDeliveries = tr.children[5].textContent.trim();
        var balance = tr.children[6].textContent.trim().replace('Rs.', '').trim();
        var rating = tr.children[7].textContent.trim().replace('⭐ ', '');

        var lastName = t.getAttribute('data-last-name') || '';

        // Open edit modal
        openEditDeliveryModal(id, firstName, lastName, email, phone, totalDeliveries, balance, rating);
      }

      // Delete delivery agent button
      if (t.classList.contains('btn-delete')) {
        var row = t.closest('tr');
        if (!row) return;
        var btnEdit = row.querySelector('.btn-edit');
        var delId = btnEdit ? btnEdit.getAttribute('data-user-id') : (row.children[0] ? row.children[0].textContent.trim() : '');
        if (!delId) return;
        if (!confirm('Delete this delivery agent (User ID ' + delId + ')?')) return;
        t.disabled = true;
        delete_delivery(delId).then(function (ok) {
          if (ok && row && row.parentNode) {
            row.parentNode.removeChild(row);
          } else {
            t.disabled = false;
          }
        }).catch(function () { t.disabled = false; });
      }

      // Ban/Unban delivery agent button - check by button text
      var label = (t.textContent || '').trim().toLowerCase();
      if (label === 'ban' || label === 'unban') {
        var trB = t.closest('tr');
        if (!trB) return;
        var btnEdit = trB.querySelector('.btn-edit');
        var uid = btnEdit ? btnEdit.getAttribute('data-user-id') : (trB.children[0] ? trB.children[0].textContent.trim() : '');
        if (!uid) return;

        var isBanAction = label === 'ban';
        var confirmMsg = isBanAction ? 'Ban this delivery agent?' : 'Unban this delivery agent?';
        if (!confirm(confirmMsg)) return;

        t.disabled = true;
        ban_delivery(uid, isBanAction).then(function (ok) {
          if (ok) {
            alert(isBanAction ? 'Delivery agent banned successfully!' : 'Delivery agent unbanned successfully!');
            location.reload();
          }
          t.disabled = false;
        }).catch(function () { t.disabled = false; });
        return;
      }

      // Change password functionality
      if (t.classList.contains('btn-secondary')) {
        var label = (t.textContent || '').trim().toLowerCase();
        if (label.indexOf('change password') === -1) return;
        var trP = t.closest('tr');
        if (!trP) return;
        var btnEdit = trP.querySelector('.btn-edit');
        var uid = btnEdit ? btnEdit.getAttribute('data-user-id') : (trP.children[0] ? trP.children[0].textContent.trim() : '');
        if (!uid) return;
        var np = prompt('Enter new password:');
        if (np === null) return;
        var cp = prompt('Confirm new password:');
        if (cp === null) return;
        t.disabled = true;
        change_password_delivery(uid, np, cp).then(function (ok) {
          if (ok) alert('Password changed successfully');
          t.disabled = false;
        }).catch(function () { t.disabled = false; });
      }
    });
  });

  // Create add delivery modal
  function createAddDeliveryModal() {
    var modal = document.createElement('div');
    modal.id = 'addDeliveryModal';
    modal.className = 'modal';
    modal.style.cssText = 'display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.5);';
    modal.innerHTML = `
      <div class="modal-content" style="background-color: #fefefe; margin: 5% auto; padding: 0; border-radius: 8px; width: 90%; max-width: 600px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        <div class="modal-header" style="padding: 20px; border-bottom: 1px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center;">
          <h2 class="modal-title" style="margin: 0; font-size: 1.5rem; font-weight: 600; color: #111827;">Add New Delivery Agent</h2>
          <button type="button" class="modal-close" onclick="closeAddDeliveryModal()" style="background: none; border: none; font-size: 28px; font-weight: bold; color: #9ca3af; cursor: pointer; padding: 0; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center;">&times;</button>
        </div>
        <form id="addDeliveryForm" style="padding: 20px;">
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
            <div class="form-group" style="margin-bottom: 16px;">
              <label style="display: block; margin-bottom: 6px; font-weight: 500; color: #374151; font-size: 0.9rem;">First Name *</label>
              <input type="text" name="first_name" id="add-delivery-first-name" required style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box;">
            </div>
            <div class="form-group" style="margin-bottom: 16px;">
              <label style="display: block; margin-bottom: 6px; font-weight: 500; color: #374151; font-size: 0.9rem;">Last Name *</label>
              <input type="text" name="last_name" id="add-delivery-last-name" required style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box;">
            </div>
          </div>
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
            <div class="form-group" style="margin-bottom: 16px;">
              <label style="display: block; margin-bottom: 6px; font-weight: 500; color: #374151; font-size: 0.9rem;">Email *</label>
              <input type="email" name="email" id="add-delivery-email" required style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box;">
            </div>
            <div class="form-group" style="margin-bottom: 16px;">
              <label style="display: block; margin-bottom: 6px; font-weight: 500; color: #374151; font-size: 0.9rem;">Phone *</label>
              <input type="text" name="phone" id="add-delivery-phone" required style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box;">
            </div>
          </div>
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
            <div class="form-group" style="margin-bottom: 20px;">
              <label style="display: block; margin-bottom: 6px; font-weight: 500; color: #374151; font-size: 0.9rem;">Password *</label>
              <input type="password" name="password" id="add-delivery-password" required minlength="6" style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box;">
              <small style="color: #6b7280; font-size: 0.85rem;">Minimum 6 characters</small>
            </div>
            <div class="form-group" style="margin-bottom: 20px;">
              <label style="display: block; margin-bottom: 6px; font-weight: 500; color: #374151; font-size: 0.9rem;">Confirm Password *</label>
              <input type="password" name="Confirm_password" id="add-delivery-confirm-password" required minlength="6" style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box;">
              <small style="color: #6b7280; font-size: 0.85rem;">Re-enter password</small>
            </div>
          </div>
          <div class="modal-actions" style="display: flex; justify-content: flex-end; gap: 10px; padding-top: 15px; border-top: 1px solid #e5e7eb;">
            <button type="button" class="btn-secondary" onclick="closeAddDeliveryModal()" style="padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-size: 0.95rem; font-weight: 500; background-color: #f3f4f6; color: #374151;">Cancel</button>
            <button type="submit" class="btn-primary" style="padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-size: 0.95rem; font-weight: 500; background-color: #3BB44A; color: white;">Add Delivery Agent</button>
          </div>
        </form>
      </div>
    `;
    document.body.appendChild(modal);
    return modal;
  }

  // Open  add delivery modal
  window.openAddDeliveryModal = function () {
    var modal = document.getElementById('addDeliveryModal') || createAddDeliveryModal();

    // Reset form
    var form = document.getElementById('addDeliveryForm');
    if (form) form.reset();

    modal.style.display = 'block';

    // Setup form submit handler
    form.onsubmit = function (e) {
      e.preventDefault();
      var pwd = form.querySelector('#add-delivery-password').value;
      var cpwd = form.querySelector('#add-delivery-confirm-password').value;
      if (pwd !== cpwd) {
        alert('Passwords do not match. Please try again.');
        return;
      }
      var formData = new FormData(form);
      formData.append('action', 'create');

      fetch('handle/handle-deliveries.php', {
        method: 'POST',
        body: formData,
        credentials: 'same-origin'
      })
        .then(function (res) { return res.json().catch(function () { return { ok: false, errors: ['Invalid JSON'] }; }); })
        .then(function (data) {
          if (!data || data.ok !== true) {
            alert((data && data.errors && data.errors.join('\\n')) || 'Failed to create delivery agent');
            return;
          }
          alert('Delivery agent created successfully!');
          closeAddDeliveryModal();
          window.location.reload();
        })
        .catch(function (err) { alert('Request failed: ' + err.message); });
    };
  };

  // Close add delivery modal
  window.closeAddDeliveryModal = function () {
    var modal = document.getElementById('addDeliveryModal');
    if (modal) modal.style.display = 'none';
  };

  // Create edit delivery modal
  function createEditDeliveryModal() {
    var modal = document.createElement('div');
    modal.id = 'editDeliveryModal';
    modal.className = 'modal';
    modal.style.cssText = 'display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.5);';
    modal.innerHTML = `
      <div class="modal-content" style="background-color: #fefefe; margin: 5% auto; padding: 0; border-radius: 8px; width: 90%; max-width: 600px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        <div class="modal-header" style="padding: 20px; border-bottom: 1px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center;">
          <h2 class="modal-title" style="margin: 0; font-size: 1.5rem; font-weight: 600; color: #111827;">Edit Delivery Agent</h2>
          <button type="button" class="modal-close" onclick="closeEditDeliveryModal()" style="background: none; border: none; font-size: 28px; font-weight: bold; color: #9ca3af; cursor: pointer; padding: 0; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center;">&times;</button>
        </div>
        <form id="editDeliveryForm" style="padding: 20px;">
          <input type="hidden" name="id" id="edit-delivery-id">
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
            <div class="form-group" style="margin-bottom: 16px;">
              <label style="display: block; margin-bottom: 6px; font-weight: 500; color: #374151; font-size: 0.9rem;">First Name</label>
              <input type="text" name="first_name" id="edit-delivery-first-name" style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box;">
            </div>
            <div class="form-group" style="margin-bottom: 16px;">
              <label style="display: block; margin-bottom: 6px; font-weight: 500; color: #374151; font-size: 0.9rem;">Last Name</label>
              <input type="text" name="last_name" id="edit-delivery-last-name" style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box;">
            </div>
          </div>
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
            <div class="form-group" style="margin-bottom: 16px;">
              <label style="display: block; margin-bottom: 6px; font-weight: 500; color: #374151; font-size: 0.9rem;">Email</label>
              <input type="email" name="email" id="edit-delivery-email" style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box;">
            </div>
            <div class="form-group" style="margin-bottom: 16px;">
              <label style="display: block; margin-bottom: 6px; font-weight: 500; color: #374151; font-size: 0.9rem;">Phone</label>
              <input type="text" name="phone" id="edit-delivery-phone" style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box;">
            </div>
          </div>
          <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px;">
            <div class="form-group" style="margin-bottom: 16px;">
              <label style="display: block; margin-bottom: 6px; font-weight: 500; color: #374151; font-size: 0.9rem;">Total Deliveries</label>
              <input type="number" name="total_deliveries" id="edit-delivery-total-deliveries" style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box;">
            </div>
            <div class="form-group" style="margin-bottom: 16px;">
              <label style="display: block; margin-bottom: 6px; font-weight: 500; color: #374151; font-size: 0.9rem;">Balance (Rs.)</label>
              <input type="number" step="0.01" name="balance" id="edit-delivery-balance" style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box;">
            </div>
            <div class="form-group" style="margin-bottom: 16px;">
              <label style="display: block; margin-bottom: 6px; font-weight: 500; color: #374151; font-size: 0.9rem;">Rating</label>
              <input type="number" step="0.1" min="0" max="5" name="rating" id="edit-delivery-rating" style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box;">
            </div>
          </div>
          <div class="modal-actions" style="display: flex; justify-content: flex-end; gap: 10px; padding-top: 15px; border-top: 1px solid #e5e7eb;">
            <button type="button" class="btn-secondary" onclick="closeEditDeliveryModal()" style="padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-size: 0.95rem; font-weight: 500; background-color: #f3f4f6; color: #374151;">Cancel</button>
            <button type="submit" class="btn-primary" style="padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-size: 0.95rem; font-weight: 500; background-color: #3BB44A; color: white;">Save Changes</button>
          </div>
        </form>
      </div>
    `;
    document.body.appendChild(modal);
    return modal;
  }

  // Open edit delivery modal
  window.openEditDeliveryModal = function (id, firstName, lastName, email, phone, totalDeliveries, balance, rating) {
    var modal = document.getElementById('editDeliveryModal') || createEditDeliveryModal();

    // Populate form fields
    document.getElementById('edit-delivery-id').value = id;
    document.getElementById('edit-delivery-first-name').value = firstName;
    document.getElementById('edit-delivery-last-name').value = lastName;
    document.getElementById('edit-delivery-email').value = email;
    document.getElementById('edit-delivery-phone').value = phone;
    document.getElementById('edit-delivery-total-deliveries').value = totalDeliveries;
    document.getElementById('edit-delivery-balance').value = balance;
    document.getElementById('edit-delivery-rating').value = rating;

    modal.style.display = 'block';

    // Setup form submit handler
    var form = document.getElementById('editDeliveryForm');
    form.onsubmit = function (e) {
      e.preventDefault();
      var formData = new FormData(form);
      formData.append('action', 'edit');

      fetch('handle/handle-deliveries.php', {
        method: 'POST',
        body: formData,
        credentials: 'same-origin'
      })
        .then(function (res) { return res.json().catch(function () { return { ok: false, errors: ['Invalid JSON'] }; }); })
        .then(function (data) {
          if (!data || data.ok !== true) {
            alert((data && data.errors && data.errors.join('\\n')) || 'Failed to update delivery agent');
            return;
          }
          alert('Delivery agent updated successfully!');
          closeEditDeliveryModal();
          window.location.reload();
        })
        .catch(function (err) { alert('Request failed: ' + err.message); });
    };
  };

  // Close edit delivery modal
  window.closeEditDeliveryModal = function () {
    var modal = document.getElementById('editDeliveryModal');
    if (modal) modal.style.display = 'none';
  };

  // Delete delivery function
  window.delete_delivery = function (id) {
    var form = new FormData();
    form.append('action', 'delete');
    form.append('id', id);
    return fetch('handle/handle-deliveries.php', { method: 'POST', body: form, credentials: 'same-origin' })
      .then(function (res) { return res.json().catch(function () { return { ok: false, errors: ['Invalid JSON'] }; }); })
      .then(function (data) {
        if (!data || data.ok !== true) {
          alert((data && data.errors && data.errors.join('\\n')) || 'Failed to delete delivery agent');
          return false;
        }
        return true;
      })
      .catch(function (err) { alert('Request failed: ' + err.message); return false; });
  };

  // Ban delivery function
  window.ban_delivery = function (id, banStatus) {
    var form = new FormData();
    form.append('action', 'ban_delivery');
    form.append('id', id);
    form.append('ban_status', banStatus ? '1' : '0');
    return fetch('handle/handle-deliveries.php', { method: 'POST', body: form, credentials: 'same-origin' })
      .then(function (res) { return res.json().catch(function () { return { ok: false, errors: ['Invalid JSON'] }; }); })
      .then(function (data) {
        if (!data || data.ok !== true) {
          alert((data && data.errors && data.errors.join('\\n')) || 'Failed to ban/unban delivery agent');
          return false;
        }
        return true;
      })
      .catch(function (err) { alert('Request failed: ' + err.message); return false; });
  };

  // Change password function
  window.change_password_delivery = function (id, newpassword, confirmpassword) {
    var form = new FormData();
    form.append('action', 'change_password');
    form.append('id', id);
    form.append('newpassword', newpassword);
    form.append('confirmpassword', confirmpassword);
    return fetch('handle/handle-deliveries.php', { method: 'POST', body: form, credentials: 'same-origin' })
      .then(function (res) { return res.json().catch(function () { return { ok: false, errors: ['Invalid JSON'] }; }); })
      .then(function (data) {
        if (!data || data.ok !== true) {
          alert((data && data.errors && data.errors.join('\\n')) || 'Failed to change password');
          return false;
        }
        return true;
      })
      .catch(function (err) { alert('Request failed: ' + err.message); return false; });
  };
})();
