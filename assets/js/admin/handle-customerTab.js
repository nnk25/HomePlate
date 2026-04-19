(function () {
  document.addEventListener('DOMContentLoaded', function () {

    document.addEventListener('click', function (e) {
      var t = e.target;
      if (!t || !t.classList) return;
      var customerTab = t.closest('#customer');
      if (!customerTab) return;

      if (t.classList.contains('btn-edit')) {
        var tr = t.closest('tr');
        if (!tr) return;
        var id = tr.children[0] ? tr.children[0].textContent.trim() : '';
        if (!id) return;

        // Column order: [0]=ID [1]=First Name [2]=Last Name [3]=Email [4]=Phone [5]=Created At
        var firstName = tr.children[1].textContent.trim();
        var lastName  = tr.children[2].textContent.trim();
        var email     = tr.children[3].textContent.trim();
        var phone     = tr.children[4].textContent.trim();

        // Open edit modal
        openEditCustomerModal(id, firstName, lastName, email, phone);
      }

      // Remove the Cancel and Save button handlers - no longer needed for inline edit

      // Delete customer button
      if (t.classList.contains('btn-delete')) {
        var row = t.closest('tr');
        if (!row) return;
        var delId = row.children[0] ? row.children[0].textContent.trim() : '';
        if (!delId) return;
        if (!confirm('Delete this customer (User ID ' + delId + ')?')) return;
        t.disabled = true;
        delete_customer(delId).then(function (ok) {
          if (ok && row && row.parentNode) {
            row.parentNode.removeChild(row);
          } else {
            t.disabled = false;
          }
        }).catch(function () { t.disabled = false; });
      }

      // Ban/Unban customer button - check by button text instead of class
      var label = (t.textContent || '').trim().toLowerCase();
      if (label === 'ban' || label === 'unban') {
        var trB = t.closest('tr');
        if (!trB) return;
        var uid = trB.children[0] ? trB.children[0].textContent.trim() : '';
        if (!uid) return;

        var isBanAction = label === 'ban';
        var confirmMsg = isBanAction ? 'Ban this customer?' : 'Unban this customer?';
        if (!confirm(confirmMsg)) return;

        t.disabled = true;
        ban_customer(uid, isBanAction).then(function (ok) {
          if (ok) {
            alert(isBanAction ? 'Customer banned successfully!' : 'Customer unbanned successfully!');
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
        var uid = trP.children[0] ? trP.children[0].textContent.trim() : '';
        if (!uid) return;
        var np = prompt('Enter new password:');
        if (np === null) return;
        var cp = prompt('Confirm new password:');
        if (cp === null) return;
        t.disabled = true;
        change_password(uid, np, cp).then(function (ok) {
          if (ok) alert('Password changed successfully');
          t.disabled = false;
        }).catch(function () { t.disabled = false; });
      }
    });
  });

  // Create edit customer modal
  function createEditCustomerModal() {
    var modal = document.createElement('div');
    modal.id = 'editCustomerModal';
    modal.className = 'modal';
    modal.style.cssText = 'display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.5);';
    modal.innerHTML = `
      <div class="modal-content" style="background-color: #fefefe; margin: 5% auto; padding: 0; border-radius: 8px; width: 90%; max-width: 500px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        <div class="modal-header" style="padding: 20px; border-bottom: 1px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center;">
          <h2 class="modal-title" style="margin: 0; font-size: 1.5rem; font-weight: 600; color: #111827;">Edit Customer</h2>
          <button type="button" class="modal-close" onclick="closeEditCustomerModal()" style="background: none; border: none; font-size: 28px; font-weight: bold; color: #9ca3af; cursor: pointer; padding: 0; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center;">&times;</button>
        </div>
        <form id="editCustomerForm" style="padding: 20px;">
          <input type="hidden" name="id" id="edit-customer-id">
          <div class="form-group" style="margin-bottom: 16px;">
            <label style="display: block; margin-bottom: 6px; font-weight: 500; color: #374151; font-size: 0.9rem;">First Name</label>
            <input type="text" name="first_name" id="edit-first-name" required style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box;">
          </div>
          <div class="form-group" style="margin-bottom: 16px;">
            <label style="display: block; margin-bottom: 6px; font-weight: 500; color: #374151; font-size: 0.9rem;">Last Name</label>
            <input type="text" name="last_name" id="edit-last-name" required style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box;">
          </div>
          <div class="form-group" style="margin-bottom: 16px;">
            <label style="display: block; margin-bottom: 6px; font-weight: 500; color: #374151; font-size: 0.9rem;">Email</label>
            <input type="email" name="email" id="edit-email" required style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box;">
          </div>
          <div class="form-group" style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 6px; font-weight: 500; color: #374151; font-size: 0.9rem;">Phone</label>
            <input type="text" name="phone" id="edit-phone" style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box;">
          </div>
          <div class="modal-actions" style="display: flex; justify-content: flex-end; gap: 10px; padding-top: 15px; border-top: 1px solid #e5e7eb;">
            <button type="button" class="btn-secondary" onclick="closeEditCustomerModal()" style="padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-size: 0.95rem; font-weight: 500; background-color: #f3f4f6; color: #374151;">Cancel</button>
            <button type="submit" class="btn-primary" style="padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-size: 0.95rem; font-weight: 500; background-color: #3BB44A; color: white;">Save Changes</button>
          </div>
        </form>
      </div>
    `;
    document.body.appendChild(modal);
    return modal;
  }

  // Open edit customer modal
  window.openEditCustomerModal = function (id, firstName, lastName, email, phone) {
    var modal = document.getElementById('editCustomerModal') || createEditCustomerModal();

    // Populate form fields
    document.getElementById('edit-customer-id').value = id;
    document.getElementById('edit-first-name').value = firstName;
    document.getElementById('edit-last-name').value = lastName;
    document.getElementById('edit-email').value = email;
    document.getElementById('edit-phone').value = phone;

    modal.style.display = 'block';

    // Setup form submit handler
    var form = document.getElementById('editCustomerForm');
    form.onsubmit = function (e) {
      e.preventDefault();
      var formData = new FormData(form);
      formData.append('action', 'edit_customer');

      fetch('handle/handle-customer.php', {
        method: 'POST',
        body: formData,
        credentials: 'same-origin'
      })
        .then(function (res) { return res.json().catch(function () { return { ok: false, errors: ['Invalid JSON'] }; }); })
        .then(function (data) {
          if (!data || data.ok !== true) {
            alert((data && data.errors && data.errors.join('\\n')) || 'Failed to update customer');
            return;
          }
          alert('Customer updated successfully!');
          closeEditCustomerModal();
          window.location.reload();
        })
        .catch(function (err) { alert('Request failed: ' + err.message); });
    };
  };

  // Close edit customer modal
  window.closeEditCustomerModal = function () {
    var modal = document.getElementById('editCustomerModal');
    if (modal) modal.style.display = 'none';
  };

  function restoreCustomerActions(td, id) {
    td.innerHTML = (
      '<div class="action-buttons">' +
      '<button class="btn-action btn-edit" data-id="' + id + '">Edit</button>' +
      '<button class="btn-action btn-delete" data-id="' + id + '">Delete</button>' +
      '<button class="btn-action btn-secondary" data-id="' + id + '">Ban</button>' +
      '<button class="btn-action btn-secondary" data-id="' + id + '">Change Password</button>' +
      '</div>'
    );
  }

  function encodeHtml(str) {
    return (str || '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  window.edit_customer = function (id, first_name, last_name, email, phone) {
    var form = new FormData();
    form.append('action', 'edit_customer');
    form.append('id', id);
    if (first_name !== '') form.append('first_name', first_name);
    if (last_name !== '') form.append('last_name', last_name);
    if (email !== '') form.append('email', email);
    if (phone !== '') form.append('phone', phone);
    return fetch('handle/handle-customer.php', { method: 'POST', body: form, credentials: 'same-origin' })
      .then(function (res) { return res.json().catch(function () { return { ok: false, errors: ['Invalid JSON'] }; }); })
      .then(function (data) {
        if (!data || data.ok !== true) {
          alert((data && data.errors && data.errors.join('\n')) || 'Failed to update customer');
          return false;
        }
        return true;
      })
      .catch(function (err) { alert('Request failed: ' + err.message); return false; });
  };

  window.delete_customer = function (id) {
    var form = new FormData();
    form.append('action', 'delete_customer');
    form.append('id', id);
    return fetch('handle/handle-customer.php', { method: 'POST', body: form, credentials: 'same-origin' })
      .then(function (res) { return res.json().catch(function () { return { ok: false, errors: ['Invalid JSON'] }; }); })
      .then(function (data) {
        if (!data || data.ok !== true) {
          alert((data && data.errors && data.errors.join('\n')) || 'Failed to delete customer');
          return false;
        }
        return true;
      })
      .catch(function (err) { alert('Request failed: ' + err.message); return false; });
  };

  window.change_password = function (id, newpassword, confirmpassword) {
    var form = new FormData();
    form.append('action', 'change_password');
    form.append('id', id);
    form.append('newpassword', newpassword);
    form.append('confirmpassword', confirmpassword);
    return fetch('handle/handle-customer.php', { method: 'POST', body: form, credentials: 'same-origin' })
      .then(function (res) { return res.json().catch(function () { return { ok: false, errors: ['Invalid JSON'] }; }); })
      .then(function (data) {
        if (!data || data.ok !== true) {
          alert((data && data.errors && data.errors.join('\n')) || 'Failed to change password');
          return false;
        }
        return true;
      })
      .catch(function (err) { alert('Request failed: ' + err.message); return false; });
  };

  window.ban_customer = function (id, banStatus) {
    var form = new FormData();
    form.append('action', 'ban_customer');
    form.append('id', id);
    form.append('ban_status', banStatus ? '1' : '0');
    return fetch('handle/handle-customer.php', { method: 'POST', body: form, credentials: 'same-origin' })
      .then(function (res) { return res.json().catch(function () { return { ok: false, errors: ['Invalid JSON'] }; }); })
      .then(function (data) {
        if (!data || data.ok !== true) {
          alert((data && data.errors && data.errors.join('\\n')) || 'Failed to ban/unban customer');
          return false;
        }
        return true;
      })
      .catch(function (err) { alert('Request failed: ' + err.message); return false; });
  };
})();
