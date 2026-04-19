(function () {
  document.addEventListener('DOMContentLoaded', function () {

    document.addEventListener('click', async function (e) {
      var t = e.target;
      if (!t || !t.classList) return;
      var cookTab = t.closest('#cook');
      if (!cookTab) return;

      // Add Cook button
      if (t.textContent && t.textContent.trim() === 'Add Cook') {
        openAddChefModal();
        return;
      }

      // Edit button - open modal
      if (t.classList.contains('btn-edit')) {
        var tr = t.closest('tr');
        if (!tr) return;
        var id = tr.children[0] ? tr.children[0].textContent.trim() : '';
        if (!id) return;

        // Get current values from table
        var firstName = tr.children[2].textContent.trim();
        var lastName = tr.children[3].textContent.trim();
        var businessName = tr.children[4].textContent.trim();
        var email = tr.children[5].textContent.trim();
        var phone = tr.children[6].textContent.trim();

        var bio = t.getAttribute('data-bio') || '';
        var specialties = t.getAttribute('data-specialties') || '';
        var experience = t.getAttribute('data-experience') || '';
        var address = t.getAttribute('data-address') || '';

        // Open edit modal
        openEditChefModal(id, firstName, lastName, businessName, email, phone, bio, specialties, experience, address);
      }

      // Delete chef button
      if (t.classList.contains('btn-delete')) {
        var row = t.closest('tr');
        if (!row) return;
        var delId = row.children[0] ? row.children[0].textContent.trim() : '';
        if (!delId) return;
        if (!await customConfirm('Delete this chef (User ID ' + delId + ')?')) return;
        t.disabled = true;
        delete_chef(delId).then(function (ok) {
          if (ok && row && row.parentNode) {
            row.parentNode.removeChild(row);
          } else {
            t.disabled = false;
          }
        }).catch(function () { t.disabled = false; });
      }

      // Ban/Unban chef button - check by button text
      var label = (t.textContent || '').trim().toLowerCase();
      if (label === 'ban' || label === 'unban') {
        var trB = t.closest('tr');
        if (!trB) return;
        var uid = trB.children[0] ? trB.children[0].textContent.trim() : '';
        if (!uid) return;

        var isBanAction = label === 'ban';
        var confirmMsg = isBanAction ? 'Ban this chef?' : 'Unban this chef?';
        if (!await customConfirm(confirmMsg)) return;

        t.disabled = true;
        ban_chef(uid, isBanAction).then(function (ok) {
          if (ok) {
            alert(isBanAction ? 'Chef banned successfully!' : 'Chef unbanned successfully!');
            window.performReload();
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

  // Create add chef modal
  function createAddChefModal() {
    var modal = document.createElement('div');
    modal.id = 'addChefModal';
    modal.className = 'modal';
    modal.style.cssText = 'display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.5);';
    modal.innerHTML = `
      <div class="modal-content" style="background-color: #fefefe; margin: 5% auto; padding: 0; border-radius: 8px; width: 90%; max-width: 600px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        <div class="modal-header" style="padding: 20px; border-bottom: 1px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center;">
          <h2 class="modal-title" style="margin: 0; font-size: 1.5rem; font-weight: 600; color: #111827;">Add New Chef</h2>
          <button type="button" class="modal-close" onclick="closeAddChefModal()" style="background: none; border: none; font-size: 28px; font-weight: bold; color: #9ca3af; cursor: pointer; padding: 0; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center;">&times;</button>
        </div>
        <form id="addChefForm" style="padding: 20px;">
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
            <div class="form-group" style="margin-bottom: 16px;">
              <label style="display: block; margin-bottom: 6px; font-weight: 500; color: #374151; font-size: 0.9rem;">First Name *</label>
              <input type="text" name="first_name" id="add-chef-first-name" required style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box;">
            </div>
            <div class="form-group" style="margin-bottom: 16px;">
              <label style="display: block; margin-bottom: 6px; font-weight: 500; color: #374151; font-size: 0.9rem;">Last Name *</label>
              <input type="text" name="last_name" id="add-chef-last-name" required style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box;">
            </div>
          </div>
          <div class="form-group" style="margin-bottom: 16px;">
            <label style="display: block; margin-bottom: 6px; font-weight: 500; color: #374151; font-size: 0.9rem;">Business Name *</label>
            <input type="text" name="business_name" id="add-chef-business-name" required style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box;">
          </div>
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
            <div class="form-group" style="margin-bottom: 16px;">
              <label style="display: block; margin-bottom: 6px; font-weight: 500; color: #374151; font-size: 0.9rem;">Email *</label>
              <input type="email" name="email" id="add-chef-email" required style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box;">
            </div>
            <div class="form-group" style="margin-bottom: 16px;">
              <label style="display: block; margin-bottom: 6px; font-weight: 500; color: #374151; font-size: 0.9rem;">Phone</label>
              <input type="text" name="phone" id="add-chef-phone" style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box;">
            </div>
          </div>
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
            <div class="form-group" style="margin-bottom: 20px;">
              <label style="display: block; margin-bottom: 6px; font-weight: 500; color: #374151; font-size: 0.9rem;">Password *</label>
              <input type="password" name="password" id="add-chef-password" required minlength="6" style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box;">
              <small style="color: #6b7280; font-size: 0.85rem;">Minimum 6 characters</small>
            </div>
            <div class="form-group" style="margin-bottom: 20px;">
              <label style="display: block; margin-bottom: 6px; font-weight: 500; color: #374151; font-size: 0.9rem;">Confirm Password *</label>
              <input type="password" name="confirm" id="add-chef-confirm" required minlength="6" style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box;">
            </div>
          </div>
          <div class="modal-actions" style="display: flex; justify-content: flex-end; gap: 10px; padding-top: 15px; border-top: 1px solid #e5e7eb;">
            <button type="button" class="btn-secondary" onclick="closeAddChefModal()" style="padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-size: 0.95rem; font-weight: 500; background-color: #f3f4f6; color: #374151;">Cancel</button>
            <button type="submit" class="btn-primary" style="padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-size: 0.95rem; font-weight: 500; background-color: #3BB44A; color: white;">Add Chef</button>
          </div>
        </form>
      </div>
    `;
    document.body.appendChild(modal);
    return modal;
  }

  // Open add chef modal
  window.openAddChefModal = function () {
    var modal = document.getElementById('addChefModal') || createAddChefModal();

    // Reset form
    var form = document.getElementById('addChefForm');
    if (form) form.reset();

    modal.style.display = 'block';

    // Setup form submit handler
    form.onsubmit = function (e) {
      e.preventDefault();
      var formData = new FormData(form);
      formData.append('action', 'create_chef');

      fetch('handle/handle-chef.php', {
        method: 'POST',
        body: formData,
        credentials: 'same-origin'
      })
        .then(function (res) { return res.json().catch(function () { return { ok: false, errors: ['Invalid JSON'] }; }); })
        .then(function (data) {
          if (!data || data.ok !== true) {
            alert((data && data.errors && data.errors.join('\\n')) || 'Failed to create chef');
            return;
          }
          alert('Chef created successfully!');
          closeAddChefModal();
          window.performReload();
        })
        .catch(function (err) { alert('Request failed: ' + err.message); });
    };
  };

  // Close add chef modal
  window.closeAddChefModal = function () {
    var modal = document.getElementById('addChefModal');
    if (modal) modal.style.display = 'none';
  };

  // Create edit chef modal
  function createEditChefModal() {
    var modal = document.createElement('div');
    modal.id = 'editChefModal';
    modal.className = 'modal';
    modal.style.cssText = 'display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.5);';
    modal.innerHTML = `
      <div class="modal-content" style="background-color: #fefefe; margin: 5% auto; padding: 0; border-radius: 8px; width: 90%; max-width: 600px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        <div class="modal-header" style="padding: 20px; border-bottom: 1px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center;">
          <h2 class="modal-title" style="margin: 0; font-size: 1.5rem; font-weight: 600; color: #111827;">Edit Chef</h2>
          <button type="button" class="modal-close" onclick="closeEditChefModal()" style="background: none; border: none; font-size: 28px; font-weight: bold; color: #9ca3af; cursor: pointer; padding: 0; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center;">&times;</button>
        </div>
        <form id="editChefForm" style="padding: 20px;">
          <input type="hidden" name="id" id="edit-chef-id">
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
            <div class="form-group" style="margin-bottom: 16px;">
              <label style="display: block; margin-bottom: 6px; font-weight: 500; color: #374151; font-size: 0.9rem;">First Name</label>
              <input type="text" name="first_name" id="edit-chef-first-name" required style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box;">
            </div>
            <div class="form-group" style="margin-bottom: 16px;">
              <label style="display: block; margin-bottom: 6px; font-weight: 500; color: #374151; font-size: 0.9rem;">Last Name</label>
              <input type="text" name="last_name" id="edit-chef-last-name" required style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box;">
            </div>
          </div>
          <div class="form-group" style="margin-bottom: 16px;">
            <label style="display: block; margin-bottom: 6px; font-weight: 500; color: #374151; font-size: 0.9rem;">Business Name</label>
            <input type="text" name="business_name" id="edit-chef-business-name" required style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box;">
          </div>
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
            <div class="form-group" style="margin-bottom: 16px;">
              <label style="display: block; margin-bottom: 6px; font-weight: 500; color: #374151; font-size: 0.9rem;">Email</label>
              <input type="email" name="email" id="edit-chef-email" required style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box;">
            </div>
            <div class="form-group" style="margin-bottom: 20px;">
              <label style="display: block; margin-bottom: 6px; font-weight: 500; color: #374151; font-size: 0.9rem;">Phone</label>
              <input type="text" name="phone" id="edit-chef-phone" style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box;">
            </div>
          </div>
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
            <div class="form-group" style="margin-bottom: 16px;">
              <label style="display: block; margin-bottom: 6px; font-weight: 500; color: #374151; font-size: 0.9rem;">Specialties</label>
              <input type="text" name="specialties" id="edit-chef-specialties" style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box;">
            </div>
            <div class="form-group" style="margin-bottom: 16px;">
              <label style="display: block; margin-bottom: 6px; font-weight: 500; color: #374151; font-size: 0.9rem;">Experience Years</label>
              <input type="number" name="experience_years" id="edit-chef-experience" style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box;">
            </div>
          </div>
          <div class="form-group" style="margin-bottom: 16px;">
            <label style="display: block; margin-bottom: 6px; font-weight: 500; color: #374151; font-size: 0.9rem;">Kitchen Address</label>
            <input type="text" name="kitchen_address" id="edit-chef-address" style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box;">
          </div>
          <div class="form-group" style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 6px; font-weight: 500; color: #374151; font-size: 0.9rem;">Bio</label>
            <textarea name="bio" id="edit-chef-bio" rows="3" style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box; resize: vertical;"></textarea>
          </div>
          <div class="modal-actions" style="display: flex; justify-content: flex-end; gap: 10px; padding-top: 15px; border-top: 1px solid #e5e7eb;">
            <button type="button" class="btn-secondary" onclick="closeEditChefModal()" style="padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-size: 0.95rem; font-weight: 500; background-color: #f3f4f6; color: #374151;">Cancel</button>
            <button type="submit" class="btn-primary" style="padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-size: 0.95rem; font-weight: 500; background-color: #3BB44A; color: white;">Save Changes</button>
          </div>
        </form>
      </div>
    `;
    document.body.appendChild(modal);
    return modal;
  }

  // Open edit chef modal
  window.openEditChefModal = function (id, firstName, lastName, businessName, email, phone, bio, specialties, experience, address) {
    var modal = document.getElementById('editChefModal') || createEditChefModal();

    // Populate form fields
    document.getElementById('edit-chef-id').value = id;
    document.getElementById('edit-chef-first-name').value = firstName;
    document.getElementById('edit-chef-last-name').value = lastName;
    document.getElementById('edit-chef-business-name').value = businessName;
    document.getElementById('edit-chef-email').value = email;
    document.getElementById('edit-chef-phone').value = phone;
    document.getElementById('edit-chef-bio').value = bio || '';
    document.getElementById('edit-chef-specialties').value = specialties || '';
    document.getElementById('edit-chef-experience').value = experience || '';
    document.getElementById('edit-chef-address').value = address || '';

    modal.style.display = 'block';

    // Setup form submit handler
    var form = document.getElementById('editChefForm');
    form.onsubmit = function (e) {
      e.preventDefault();
      var formData = new FormData(form);
      formData.append('action', 'edit_chef');

      fetch('handle/handle-chef.php', {
        method: 'POST',
        body: formData,
        credentials: 'same-origin'
      })
        .then(function (res) { return res.json().catch(function () { return { ok: false, errors: ['Invalid JSON'] }; }); })
        .then(function (data) {
          if (!data || data.ok !== true) {
            alert((data && data.errors && data.errors.join('\\n')) || 'Failed to update chef');
            return;
          }
          alert('Chef updated successfully!');
          closeEditChefModal();
          window.performReload();
        })
        .catch(function (err) { alert('Request failed: ' + err.message); });
    };
  };

  // Close edit chef modal
  window.closeEditChefModal = function () {
    var modal = document.getElementById('editChefModal');
    if (modal) modal.style.display = 'none';
  };

  // Delete chef function
  window.delete_chef = function (id) {
    var form = new FormData();
    form.append('action', 'delete_chef');
    form.append('id', id);
    return fetch('handle/handle-chef.php', { method: 'POST', body: form, credentials: 'same-origin' })
      .then(function (res) { return res.json().catch(function () { return { ok: false, errors: ['Invalid JSON'] }; }); })
      .then(function (data) {
        if (!data || data.ok !== true) {
          alert((data && data.errors && data.errors.join('\\n')) || 'Failed to delete chef');
          return false;
        }
        return true;
      })
      .catch(function (err) { alert('Request failed: ' + err.message); return false; });
  };

  // Ban chef function
  window.ban_chef = function (id, banStatus) {
    var form = new FormData();
    form.append('action', 'ban_chef');
    form.append('id', id);
    form.append('ban_status', banStatus ? '1' : '0');
    return fetch('handle/handle-chef.php', { method: 'POST', body: form, credentials: 'same-origin' })
      .then(function (res) { return res.json().catch(function () { return { ok: false, errors: ['Invalid JSON'] }; }); })
      .then(function (data) {
        if (!data || data.ok !== true) {
          alert((data && data.errors && data.errors.join('\\n')) || 'Failed to ban/unban chef');
          return false;
        }
        return true;
      })
      .catch(function (err) { alert('Request failed: ' + err.message); return false; });
  };

  // Change password function
  window.change_password = function (id, newpassword, confirmpassword) {
    var form = new FormData();
    form.append('action', 'change_password');
    form.append('id', id);
    form.append('newpassword', newpassword);
    form.append('confirmpassword', confirmpassword);
    return fetch('handle/handle-chef.php', { method: 'POST', body: form, credentials: 'same-origin' })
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
  // Create hygiene modal
  function createHygieneModal() {
    var modal = document.createElement('div');
    modal.id = 'hygieneModal';
    modal.className = 'modal';
    modal.style.cssText = 'display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.5);';
    modal.innerHTML = `
      <div class="modal-content" style="background-color: #fefefe; margin: 5% auto; padding: 0; border-radius: 8px; width: 90%; max-width: 600px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        <div class="modal-header" style="padding: 20px; border-bottom: 1px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center;">
          <h2 class="modal-title" style="margin: 0; font-size: 1.5rem; font-weight: 600; color: #111827;">Hygiene Inspection Report</h2>
          <button type="button" class="modal-close" onclick="closeHygieneModal()" style="background: none; border: none; font-size: 28px; font-weight: bold; color: #9ca3af; cursor: pointer; padding: 0; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center;">&times;</button>
        </div>
        <div class="modal-body" style="padding: 20px; text-align: center;">
            <p id="hygiene-status-text" style="font-weight: bold; font-size: 1.1rem; margin-bottom: 15px;"></p>
            <div style="background: #f9fafb; border: 1px solid #e5e7eb; padding: 10px; border-radius: 6px; margin-bottom: 20px;">
                <iframe id="hygiene-cert-pdf" src="" type="application/pdf" style="width: 100%; height: 500px; border: none; border-radius: 4px;"></iframe>
            </div>
            <p style="color: #6b7280; font-size: 0.9rem;">Review the certificate above carefully before approving.</p>
        </div>
        <div class="modal-actions" style="display: flex; justify-content: flex-end; gap: 10px; padding: 20px; border-top: 1px solid #e5e7eb;">
          <button type="button" class="btn-secondary" onclick="closeHygieneModal()" style="padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-size: 0.95rem; font-weight: 500; background-color: #f3f4f6; color: #374151;">Close</button>
          <button type="button" id="btn-approve-hygiene" class="btn-primary" style="padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-size: 0.95rem; font-weight: 500; background-color: #3BB44A; color: white;">Approve Status</button>
        </div>
      </div>
    `;
    document.body.appendChild(modal);
    return modal;
  }

  // Open hygiene modal
  window.openHygieneModal = function (id, certFile, status) {
    var modal = document.getElementById('hygieneModal') || createHygieneModal();
    var iframe = document.getElementById('hygiene-cert-pdf');
    var statusText = document.getElementById('hygiene-status-text');
    var approveBtn = document.getElementById('btn-approve-hygiene');

    // Set document source
    if (certFile && (certFile.startsWith('http') || certFile.startsWith('/'))) {
      iframe.src = certFile;
    } else {
      // PDF documents path
      iframe.src = certFile ? '../uploads/chef/hygiene_reports/' + certFile : '';
    }

    if (status === 'approved') {
      statusText.textContent = 'Current Status: Approved ✅';
      statusText.style.color = '#10B981'; // Green
      approveBtn.style.display = 'none';
    } else {
      statusText.textContent = 'Current Status: Pending ⏳';
      statusText.style.color = '#F59E0B'; // Amber
      approveBtn.style.display = 'inline-block';

      approveBtn.onclick = async function () {
        if (!await customConfirm('Are you sure you want to approve this hygiene report?')) return;

        var fd = new FormData();
        fd.append('action', 'approve_hygiene');
        fd.append('id', id);

        approveBtn.disabled = true;
        approveBtn.textContent = 'Approving...';

        fetch('handle/handle-chef.php', { method: 'POST', body: fd, credentials: 'same-origin' })
          .then(function (res) { return res.json(); })
          .then(function (data) {
            if (data.ok) {
              alert('Hygiene status approved successfully!');
              closeHygieneModal();
              window.performReload();
            } else {
              alert('Failed: ' + (data.errors ? data.errors.join('\\n') : 'Unknown error'));
              approveBtn.disabled = false;
              approveBtn.textContent = 'Approve Status';
            }
          })
          .catch(function (err) {
            alert('Error: ' + err.message);
            approveBtn.disabled = false;
            approveBtn.textContent = 'Approve Status';
          });
      };
    }

    modal.style.display = 'block';
  };

  window.closeHygieneModal = function () {
    var modal = document.getElementById('hygieneModal');
    if (modal) modal.style.display = 'none';
  };

})();
