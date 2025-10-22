(function(){
  function promptForAdmin() {
    const email = window.prompt('Enter admin email:');
    if (email === null || email.trim() === '') return; // user cancelled or empty

    const phone = window.prompt('Enter phone (optional):');
    if (phone === null) return; // user cancelled

    const password = window.prompt('Enter password:');
    if (password === null || password === '') return; // user cancelled or empty

    const confirm = window.prompt('Confirm password:');
    if (confirm === null) return; // user cancelled

    const form = new FormData();
    form.append('email', email.trim());
    form.append('phone', (phone || '').trim());
    form.append('password', password);
    form.append('confirm', confirm);

    fetch('handle-admin.php', {
      method: 'POST',
      body: form,
      credentials: 'same-origin'
    })
    .then(async (res) => {
      const text = await res.text();
      if (res.ok) {
        // On success navigate back to Admin tab to show the new entry
        window.location.href = 'users.php?tab=admin';
      } else {
        // Try to parse json error; fallback to raw text
        try {
          const data = JSON.parse(text);
          alert((data && data.errors && data.errors.join('\n')) || 'Failed to create admin');
        } catch {
          alert('Failed to create admin');
        }
        console.error(text);
      }
    })
    .catch((err) => {
      alert('Request failed: ' + err.message);
      console.error(err);
    });
  }

  document.addEventListener('DOMContentLoaded', function(){
    var btn = document.getElementById('btn-add-admin');
    if (btn) {
      btn.addEventListener('click', promptForAdmin);
    }

    // Inline Edit for Admins table (Edit -> Save/Cancel)
    document.addEventListener('click', function(e){
      var t = e.target;
      if (!t || !t.classList) return;

      // Only handle these actions within the Admins tab
      var adminTab = t.closest('#admin');
      // For edit/save/cancel we already rely on column structure in Admins tab

      if (t.classList.contains('btn-edit')) {
        if (!adminTab) return;
        var id = t.getAttribute('data-id');
        if (!id) return;
        var tr = t.closest('tr');
        if (!tr) return;

        // Cells: [0]=ID, [1]=Email, [2]=Phone, [3]=Status, [4]=Actions
        var emailTd = tr.children[1];
        var phoneTd = tr.children[2];
        var actionsTd = tr.children[4];

        // Save originals on row dataset to support cancel
        tr.dataset.origEmail = emailTd.textContent.trim();
        tr.dataset.origPhone = phoneTd.textContent.trim();
        tr.dataset.inEdit = '1';

        // Turn into inputs
        emailTd.innerHTML = '<input type="text" class="inline-input" name="email" value="' + encodeHtml(tr.dataset.origEmail) + '">';
        phoneTd.innerHTML = '<input type="text" class="inline-input" name="phone" value="' + encodeHtml(tr.dataset.origPhone) + '">';

        // Replace actions with Save/Cancel
        actionsTd.innerHTML = (
          '<div class="action-buttons">' +
            '<button class="btn-action btn-save" data-id="' + id + '">Save</button>' +
            '<button class="btn-action btn-cancel" data-id="' + id + '">Cancel</button>' +
          '</div>'
        );
      }

      if (t.classList.contains('btn-cancel')) {
        if (!adminTab) return;
        var idC = t.getAttribute('data-id');
        var trC = t.closest('tr');
        if (!trC) return;
        var emailTdC = trC.children[1];
        var phoneTdC = trC.children[2];
        var actionsTdC = trC.children[4];
        // Restore original values
        emailTdC.textContent = trC.dataset.origEmail || '';
        phoneTdC.textContent = trC.dataset.origPhone || '';
        restoreDefaultActions(actionsTdC, idC);
        delete trC.dataset.inEdit;
      }

      if (t.classList.contains('btn-save')) {
        if (!adminTab) return;
        var idS = t.getAttribute('data-id');
        var trS = t.closest('tr');
        if (!trS) return;
        var emailInput = trS.querySelector('input[name="email"]');
        var phoneInput = trS.querySelector('input[name="phone"]');
        var newEmail = emailInput ? emailInput.value.trim() : '';
        var newPhone = phoneInput ? phoneInput.value.trim() : '';
        edit_admin(idS, newEmail, newPhone).then(function(ok){
          if (!ok) return;
          // Success: update cells and restore actions
          var emailTdS = trS.children[1];
          var phoneTdS = trS.children[2];
          var actionsTdS = trS.children[4];
          emailTdS.textContent = newEmail;
          phoneTdS.textContent = newPhone;
          restoreDefaultActions(actionsTdS, idS);
          delete trS.dataset.inEdit;
        });
      }

      // Delete button in Admins tab
      if (t.classList.contains('btn-delete')) {
        if (!adminTab) return;
        var delId = t.getAttribute('data-id');
        if (!delId) return;
        if (!confirm('Delete this admin (ID ' + delId + ')?')) return;
        // Disable button to prevent double clicks
        t.disabled = true;
        delete_admin(delId).then(function(ok){
          if (ok) {
            var row = t.closest('tr');
            if (row) row.parentNode.removeChild(row);
          } else {
            t.disabled = false;
          }
        }).catch(function(){ t.disabled = false; });
      }

      // Change Password button in Admins tab (identified by button text)
      if (t.classList.contains('btn-secondary')) {
        if (!adminTab) return;
        var label = (t.textContent || '').trim().toLowerCase();
        if (label.indexOf('change password') === -1) return; // ignore other secondary buttons like Ban
        var uid = t.getAttribute('data-id');
        if (!uid) return;
        var np = prompt('Enter new password:');
        if (np === null) return;
        var cp = prompt('Confirm new password:');
        if (cp === null) return;
        t.disabled = true;
        change_password(uid, np, cp).then(function(ok){
          if (ok) {
            alert('Password changed successfully');
          }
          t.disabled = false;
        }).catch(function(){ t.disabled = false; });
      }
    });
  });

  function restoreDefaultActions(td, id) {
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

  // Expose simple global helpers per request
  window.edit_admin = function(id, email, phone) {
    var form = new FormData();
    form.append('action', 'edit_admin');
    form.append('id', id);
    if (email != null) form.append('email', email);
    if (phone != null) form.append('phone', phone);
    return fetch('handle-admin.php', { method: 'POST', body: form, credentials: 'same-origin' })
      .then(function(res){ return res.json().catch(function(){ return { ok:false, errors:['Invalid JSON'] }; }); })
      .then(function(data){
        if (!data || data.ok !== true) {
          alert((data && data.errors && data.errors.join('\n')) || 'Failed to edit admin');
          return false;
        }
        return true;
      })
      .catch(function(err){ alert('Request failed: ' + err.message); return false; });
  };

  window.delete_admin = function(admin_id) {
    var form = new FormData();
    form.append('action', 'delete_admin');
    form.append('id', admin_id);
    return fetch('handle-admin.php', { method: 'POST', body: form, credentials: 'same-origin' })
      .then(function(res){ return res.json().catch(function(){ return { ok:false, errors:['Invalid JSON'] }; }); })
      .then(function(data){
        if (!data || data.ok !== true) {
          alert((data && data.errors && data.errors.join('\n')) || 'Failed to delete admin');
          return false;
        }
        return true;
      })
      .catch(function(err){ alert('Request failed: ' + err.message); return false; });
  };

  window.change_password = function(id, newpassword, confirmpassword) {
    var form = new FormData();
    form.append('action', 'change_password');
    form.append('id', id);
    form.append('newpassword', newpassword);
    form.append('confirmpassword', confirmpassword);
    return fetch('handle-admin.php', { method: 'POST', body: form, credentials: 'same-origin' })
      .then(function(res){ return res.json().catch(function(){ return { ok:false, errors:['Invalid JSON'] }; }); })
      .then(function(data){
        if (!data || data.ok !== true) {
          alert((data && data.errors && data.errors.join('\n')) || 'Failed to change password');
          return false;
        }
        return true;
      })
      .catch(function(err){ alert('Request failed: ' + err.message); return false; });
  };
})();
