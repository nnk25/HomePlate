/* Admin Management Handler */

// Custom Confirm Modal Logic
window.customConfirm = function (message) {
    return new Promise((resolve) => {
        let overlay = document.getElementById('customConfirmOverlay');
        if (!overlay) {
            overlay = document.createElement('div');
            overlay.id = 'customConfirmOverlay';
            overlay.style.cssText = 'position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background-color: rgba(0, 0, 0, 0.5); display: flex; justify-content: center; align-items: center; z-index: 9999;';
            
            const modalBox = document.createElement('div');
            modalBox.style.cssText = 'background-color: #fff; padding: 24px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); min-width: 300px; max-width: 90%; text-align: center;';
            
            const msgP = document.createElement('p');
            msgP.id = 'customConfirmMessage';
            msgP.style.cssText = 'margin: 0 0 20px 0; font-size: 16px; color: #333;';
            
            const btnContainer = document.createElement('div');
            btnContainer.style.cssText = 'display: flex; justify-content: center; gap: 16px;';
            
            const cancelBtn = document.createElement('button');
            cancelBtn.id = 'customConfirmCancel';
            cancelBtn.className = 'btn-secondary';
            cancelBtn.innerText = 'Cancel';
            
            const okBtn = document.createElement('button');
            okBtn.id = 'customConfirmOk';
            okBtn.className = 'btn-primary';
            okBtn.innerText = 'OK';
            
            btnContainer.appendChild(cancelBtn);
            btnContainer.appendChild(okBtn);
            
            modalBox.appendChild(msgP);
            modalBox.appendChild(btnContainer);
            overlay.appendChild(modalBox);
            
            document.body.appendChild(overlay);
        }
        
        document.getElementById('customConfirmMessage').innerText = message;
        overlay.style.display = 'flex';
        
        const cleanup = () => {
            overlay.style.display = 'none';
            document.getElementById('customConfirmCancel').onclick = null;
            document.getElementById('customConfirmOk').onclick = null;
        };
        
        document.getElementById('customConfirmCancel').onclick = () => {
            cleanup();
            resolve(false);
        };
        
        document.getElementById('customConfirmOk').onclick = () => {
            cleanup();
            resolve(true);
        };
    });
};

// Custom Alert Modal Logic (Overrides native window.alert)
window.isAlertActive = false;
window.pendingReload = false;

const originalAlert = window.alert;
window.alert = function (message) {
    window.isAlertActive = true;
    let overlay = document.getElementById('customAlertOverlay');
    if (!overlay) {
        overlay = document.createElement('div');
        overlay.id = 'customAlertOverlay';
        overlay.style.cssText = 'position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background-color: rgba(0, 0, 0, 0.5); display: flex; justify-content: center; align-items: center; z-index: 10000;';
        
        const modalBox = document.createElement('div');
        modalBox.style.cssText = 'background-color: #fff; padding: 24px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); min-width: 300px; max-width: 90%; text-align: center;';
        
        const msgP = document.createElement('p');
        msgP.id = 'customAlertMessage';
        msgP.style.cssText = 'margin: 0 0 20px 0; font-size: 16px; color: #333; white-space: pre-line;';
        
        const btnContainer = document.createElement('div');
        btnContainer.style.cssText = 'display: flex; justify-content: center; gap: 16px;';
        
        const okBtn = document.createElement('button');
        okBtn.id = 'customAlertOk';
        okBtn.className = 'btn-primary';
        okBtn.innerText = 'OK';
        
        btnContainer.appendChild(okBtn);
        modalBox.appendChild(msgP);
        modalBox.appendChild(btnContainer);
        overlay.appendChild(modalBox);
        
        document.body.appendChild(overlay);
    }
    
    document.getElementById('customAlertMessage').innerText = message;
    overlay.style.display = 'flex';
    
    document.getElementById('customAlertOk').onclick = () => {
        overlay.style.display = 'none';
        window.isAlertActive = false;
        if (window.pendingReload) {
            window.location.reload();
        }
    };
};

// Safe reload handler that waits for custom alerts
window.performReload = function() {
    if (window.isAlertActive) {
        window.pendingReload = true;
    } else {
        window.location.reload();
    }
};

// Helper to show/hide generic modals if ID exists
function showModal(id) {
  var m = document.getElementById(id);
  if (m) m.style.display = 'block';
}

function closeModal(id) {
  var m = document.getElementById(id);
  if (m) m.style.display = 'none';
}

// Create Admin
function createAdmin() {
  // Validate inputs
  var pwd = document.getElementById('admin-password').value;
  var conf = document.getElementById('admin-confirm-password').value;

  if (pwd !== conf) {
    alert("Passwords do not match!");
    return;
  }

  var formdata = new FormData();
  formdata.append('action', 'create_admin');
  formdata.append('name', document.getElementById('admin-name').value);
  formdata.append('email', document.getElementById('admin-email').value);
  formdata.append('phone', document.getElementById('admin-phone').value);
  formdata.append('password', pwd);
  formdata.append('confirm', conf);

  // Disable button safely
  var btn = event.target;
  var originText = btn.textContent;
  btn.disabled = true;
  btn.textContent = 'Adding...';

  fetch('handle/handle-admin.php', {
    method: 'POST',
    body: formdata
  })
    .then(response => response.json())
    .then(data => {
      if (data.ok) {
        alert("Admin created successfully!");
        window.performReload();
      } else {
        alert("Error: " + (data.errors ? data.errors.join('\n') : 'Unknown error'));
        btn.disabled = false;
        btn.textContent = originText;
      }
    })
    .catch(err => {
      alert("Request failed: " + err.message);
      btn.disabled = false;
      btn.textContent = originText;
    });
}

// Delete Admin
async function deleteAdmin(id) {
  if (await customConfirm("Are you sure you want to delete this admin? This action cannot be undone.")) {
    var formdata = new FormData();
    formdata.append('action', 'delete_admin');
    formdata.append('id', id);

    fetch('handle/handle-admin.php', {
      method: 'POST',
      body: formdata
    })
      .then(response => response.json())
      .then(data => {
        if (data.ok) {
          alert("Admin deleted successfully.");
          window.performReload();
        } else {
          alert("Error: " + (data.errors ? data.errors.join('\n') : 'Unknown error'));
        }
      })
      .catch(err => alert("Request failed: " + err.message));
  }
}

/* --- Dynamic Modals for Edit & Password --- */

// Create Edit Modal dynamically
function createEditAdminModalElement() {
  if (document.getElementById('editAdminModal')) return;

  var div = document.createElement('div');
  div.id = 'editAdminModal';
  div.className = 'modal';
  div.innerHTML = `
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Edit Admin</h2>
            </div>
            <form id="editAdminForm">
                <input type="hidden" id="edit-admin-id">
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input id="edit-admin-email" type="email" class="form-input" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Phone</label>
                    <input id="edit-admin-phone" type="text" class="form-input" required>
                </div>
                <!-- Name is often derived/static in this system backend, but we can show it readonly or omit -->
                
                <div class="modal-actions">
                    <button type="button" class="btn-secondary" onclick="closeModal('editAdminModal')">Cancel</button>
                    <button type="button" class="btn-primary" onclick="updateAdmin()">Update</button>
                </div>
            </form>
        </div>
    `;
  document.body.appendChild(div);
}

// Open Edit Modal
window.openEditAdminModal = function (data) {
  createEditAdminModalElement();

  document.getElementById('edit-admin-id').value = data.id || '';
  document.getElementById('edit-admin-email').value = data.email || '';
  document.getElementById('edit-admin-phone').value = data.phone || '';

  showModal('editAdminModal');
};

// Update Admin
window.updateAdmin = function () {
  var id = document.getElementById('edit-admin-id').value;
  var email = document.getElementById('edit-admin-email').value;
  var phone = document.getElementById('edit-admin-phone').value;

  var fd = new FormData();
  fd.append('action', 'edit_admin');
  fd.append('id', id);
  fd.append('email', email);
  fd.append('phone', phone);

  fetch('handle/handle-admin.php', { method: 'POST', body: fd })
    .then(r => r.json())
    .then(async data => {
      if (data.ok) {
        await alert('Admin updated successfully!');
        window.performReload();
      } else {
        await alert('Error: ' + (data.errors ? data.errors.join('\\n') : 'Unknown'));
      }
    })
    .catch(async e => await alert('Error: ' + e.message));
};

// Create Password Modal dynamically
function createChangePasswordModalElement() {
  if (document.getElementById('changeAdminPasswordModal')) return;

  var div = document.createElement('div');
  div.id = 'changeAdminPasswordModal';
  div.className = 'modal';
  div.innerHTML = `
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Change Password</h2>
            </div>
            <form id="changePasswordForm">
                <input type="hidden" id="cp-admin-id">
                <div class="form-group">
                    <label class="form-label">New Password</label>
                    <input id="cp-admin-new" type="password" class="form-input" placeholder="Min 6 chars" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Confirm Password</label>
                    <input id="cp-admin-confirm" type="password" class="form-input" placeholder="Confirm new password" required>
                </div>
                
                <div class="modal-actions">
                    <button type="button" class="btn-secondary" onclick="closeModal('changeAdminPasswordModal')">Cancel</button>
                    <button type="button" class="btn-primary" onclick="changeAdminPasswordAction()">Change Password</button>
                </div>
            </form>
        </div>
    `;
  document.body.appendChild(div);
}

// Open Change Password Modal
window.openChangePasswordModal = function (id) {
  createChangePasswordModalElement();
  document.getElementById('cp-admin-id').value = id;
  document.getElementById('cp-admin-new').value = '';
  document.getElementById('cp-admin-confirm').value = '';
  showModal('changeAdminPasswordModal');
};

// Change Password Action
window.changeAdminPasswordAction = function () {
  var id = document.getElementById('cp-admin-id').value;
  var newP = document.getElementById('cp-admin-new').value;
  var confP = document.getElementById('cp-admin-confirm').value;

  if (newP !== confP) {
    alert('Passwords do not match.');
    return;
  }

  var fd = new FormData();
  fd.append('action', 'change_password');
  fd.append('id', id);
  fd.append('newpassword', newP);
  fd.append('confirmpassword', confP);

  fetch('handle/handle-admin.php', { method: 'POST', body: fd })
    .then(r => r.json())
    .then(data => {
      if (data.ok) {
        alert('Password changed successfully!');
        closeModal('changeAdminPasswordModal');
      } else {
        alert('Error: ' + (data.errors ? data.errors.join('\\n') : 'Unknown'));
      }
    })
    .catch(e => alert('Error: ' + e.message));
};