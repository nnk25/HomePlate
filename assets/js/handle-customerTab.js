(function(){
  document.addEventListener('DOMContentLoaded', function(){

    document.addEventListener('click', function(e){
      var t = e.target;
      if (!t || !t.classList) return;
      var customerTab = t.closest('#customer');
      if (!customerTab) return;

      if (t.classList.contains('btn-edit')) {
        var tr = t.closest('tr');
        if (!tr) return;
        var id = tr.children[0] ? tr.children[0].textContent.trim() : '';
        if (!id) return;
        var firstTd = tr.children[2];
        var lastTd = tr.children[3];
        var emailTd = tr.children[4];
        var phoneTd = tr.children[5];
        var actionsTd = tr.children[8];

        tr.dataset.origFirst = firstTd.textContent.trim();
        tr.dataset.origLast = lastTd.textContent.trim();
        tr.dataset.origEmail = emailTd.textContent.trim();
        tr.dataset.origPhone = phoneTd.textContent.trim();
        tr.dataset.inEdit = '1';

        firstTd.innerHTML = '<input type="text" class="inline-input" name="first_name" value="' + encodeHtml(tr.dataset.origFirst) + '">';
        lastTd.innerHTML = '<input type="text" class="inline-input" name="last_name" value="' + encodeHtml(tr.dataset.origLast) + '">';
        emailTd.innerHTML = '<input type="text" class="inline-input" name="email" value="' + encodeHtml(tr.dataset.origEmail) + '">';
        phoneTd.innerHTML = '<input type="text" class="inline-input" name="phone" value="' + encodeHtml(tr.dataset.origPhone) + '">';

        actionsTd.innerHTML = (
          '<div class="action-buttons">' +
            '<button class="btn-action btn-save" data-id="' + id + '">Save</button>' +
            '<button class="btn-action btn-cancel" data-id="' + id + '">Cancel</button>' +
          '</div>'
        );
      }

      if (t.classList.contains('btn-cancel')) {
        var trC = t.closest('tr');
        if (!trC) return;
        var firstTdC = trC.children[2];
        var lastTdC = trC.children[3];
        var emailTdC = trC.children[4];
        var phoneTdC = trC.children[5];
        var actionsTdC = trC.children[8];

        firstTdC.textContent = trC.dataset.origFirst || '';
        lastTdC.textContent = trC.dataset.origLast || '';
        emailTdC.textContent = trC.dataset.origEmail || '';
        phoneTdC.textContent = trC.dataset.origPhone || '';
        restoreCustomerActions(actionsTdC, trC.children[0].textContent.trim());
        delete trC.dataset.inEdit;
      }

      if (t.classList.contains('btn-save')) {
        var trS = t.closest('tr');
        if (!trS) return;
        var idS = trS.children[0] ? trS.children[0].textContent.trim() : '';
        if (!idS) return;
        var firstI = trS.querySelector('input[name="first_name"]');
        var lastI = trS.querySelector('input[name="last_name"]');
        var emailI = trS.querySelector('input[name="email"]');
        var phoneI = trS.querySelector('input[name="phone"]');
        var firstVal = firstI ? firstI.value.trim() : '';
        var lastVal = lastI ? lastI.value.trim() : '';
        var emailVal = emailI ? emailI.value.trim() : '';
        var phoneVal = phoneI ? phoneI.value.trim() : '';

        edit_customer(idS, firstVal, lastVal, emailVal, phoneVal).then(function(ok){
          if (!ok) return;
          trS.children[2].textContent = firstVal;
          trS.children[3].textContent = lastVal;
          trS.children[4].textContent = emailVal;
          trS.children[5].textContent = phoneVal;
          restoreCustomerActions(trS.children[8], idS);
          delete trS.dataset.inEdit;
        });
      }

      // Delete customer button
      if (t.classList.contains('btn-delete')) {
        var row = t.closest('tr');
        if (!row) return;
        var delId = row.children[0] ? row.children[0].textContent.trim() : '';
        if (!delId) return;
        if (!confirm('Delete this customer (User ID ' + delId + ')?')) return;
        t.disabled = true;
        delete_customer(delId).then(function(ok){
          if (ok && row && row.parentNode) {
            row.parentNode.removeChild(row);
          } else {
            t.disabled = false;
          }
        }).catch(function(){ t.disabled = false; });
      }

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
        change_password(uid, np, cp).then(function(ok){
          if (ok) alert('Password changed successfully');
          t.disabled = false;
        }).catch(function(){ t.disabled = false; });
      }
    });
  });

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

  window.edit_customer = function(id, first_name, last_name, email, phone) {
    var form = new FormData();
    form.append('action', 'edit_customer');
    form.append('id', id);
    if (first_name !== '') form.append('first_name', first_name);
    if (last_name !== '') form.append('last_name', last_name);
    if (email !== '') form.append('email', email);
    if (phone !== '') form.append('phone', phone);
    return fetch('handle-customer.php', { method: 'POST', body: form, credentials: 'same-origin' })
      .then(function(res){ return res.json().catch(function(){ return { ok:false, errors:['Invalid JSON'] }; }); })
      .then(function(data){
        if (!data || data.ok !== true) {
          alert((data && data.errors && data.errors.join('\n')) || 'Failed to update customer');
          return false;
        }
        return true;
      })
      .catch(function(err){ alert('Request failed: ' + err.message); return false; });
  };

  window.delete_customer = function(id) {
    var form = new FormData();
    form.append('action', 'delete_customer');
    form.append('id', id);
    return fetch('handle-customer.php', { method: 'POST', body: form, credentials: 'same-origin' })
      .then(function(res){ return res.json().catch(function(){ return { ok:false, errors:['Invalid JSON'] }; }); })
      .then(function(data){
        if (!data || data.ok !== true) {
          alert((data && data.errors && data.errors.join('\n')) || 'Failed to delete customer');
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
    return fetch('handle-customer.php', { method: 'POST', body: form, credentials: 'same-origin' })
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
