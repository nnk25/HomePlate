(function () {
  function showAddModal() {
    var modal = document.getElementById('addModal');
    if (modal) modal.style.display = 'block';
  }
  function hideAddModal() {
    var modal = document.getElementById('addModal');
    if (modal) modal.style.display = 'none';
  }
  function showEditModal() {
    var modal = document.getElementById('editModal');
    if (modal) modal.style.display = 'block';
  }
  function hideEditModal() {
    var modal = document.getElementById('editModal');
    if (modal) modal.style.display = 'none';
  }

  document.addEventListener('click', async function (e) {
    var t = e.target;
    if (!t) return;
    if (t.classList && t.classList.contains('add-btn')) {
      showAddModal();
    }
    if (t.dataset && t.dataset.close === 'add') {
      hideAddModal();
    }
    // Close when clicking outside modal-content
    var addModal = document.getElementById('addModal');
    if (t === addModal) hideAddModal();

    // Open edit modal and preload data from the row
    if (t.classList && t.classList.contains('btn-edit')) {
      var id = t.dataset.id || '';
      var name = t.dataset.name || '';
      var desc = t.dataset.description || '';
      var form = document.getElementById('editCategoryForm');
      if (!form) return;
      form.reset();
      form.querySelector('input[name="id"]').value = id;
      form.querySelector('input[name="name"]').value = name;
      form.querySelector('textarea[name="description"]').value = desc;
      showEditModal();
    }

    // Cancel edit modal
    if (t.dataset && t.dataset.close === 'edit') { hideEditModal(); }
    var editModal = document.getElementById('editModal');
    if (t === editModal) hideEditModal();

    // Delete category
    if (t.classList && t.classList.contains('btn-delete')) {
      var trd = t.closest('tr');
      if (!trd) return;
      var delId = (trd.children[0] && trd.children[0].textContent.trim()) || '';
      if (!delId) return;
      if (!await customConfirm('Delete category ID ' + delId + '?')) return;
      t.disabled = true;
      delete_category(delId).then(function (ok) {
        if (ok) {
          if (trd && trd.parentNode) trd.parentNode.removeChild(trd);
        } else { t.disabled = false; }
      }).catch(function () { t.disabled = false; });
    }

    // Toggle Activate/Deactivate category
    if (t.classList && t.classList.contains('btn-toggle')) {
      var btn = t;
      var id = btn.dataset.id;
      var isActive = parseInt(btn.dataset.active);
      var actionText = isActive ? 'Deactivate' : 'Activate';
      var newStatus = isActive ? 0 : 1;

      if (!id) return;
      if (!await customConfirm(actionText + ' category ID ' + id + '?')) return;

      btn.disabled = true;

      var fd = new FormData();
      fd.append('action', 'toggle_active');
      fd.append('id', id);
      fd.append('is_active', newStatus);

      fetch('handle/handle-categoryTab.php', { method: 'POST', body: fd, credentials: 'same-origin' })
        .then(function (res) { return res.json().catch(function () { return { ok: false, errors: ['Invalid JSON'] }; }); })
        .then(function (data) {
          if (data.ok) {
            window.performReload();
          } else {
            alert((data.errors && data.errors.join('\n')) || 'Failed to update category status');
            btn.disabled = false;
          }
        })
        .catch(function (err) {
          alert('Request failed: ' + err.message);
          btn.disabled = false;
        });
    }
  });

  document.addEventListener('submit', function (e) {
    var form = e.target;
    if (!form || form.id !== 'addCategoryForm') return;
    e.preventDefault();
    var fd = new FormData(form);
    fd.append('action', 'create_category');
    fetch('handle/handle-categoryTab.php', { method: 'POST', body: fd, credentials: 'same-origin' })
      .then(function (res) { return res.json().catch(function () { return { ok: false, errors: ['Invalid JSON'] }; }); })
      .then(function (data) {
        if (!data || data.ok !== true) {
          alert((data && data.errors && data.errors.join('\n')) || 'Failed to create category');
          return;
        }
        hideAddModal();
        // Reload to show the newly added category
        window.performReload();
      })
      .catch(function (err) { alert('Request failed: ' + err.message); });
  });

  // Submit edit form - REBUILT FROM SCRATCH
  document.getElementById('editCategoryForm').addEventListener('submit', function (e) {
    e.preventDefault();
    var form = e.target;

    // Get values
    var idInput = form.querySelector('input[name="id"]');
    var nameInput = form.querySelector('input[name="name"]');
    var descInput = form.querySelector('textarea[name="description"]');
    var imageInput = form.querySelector('input[name="image"]');

    var id = idInput ? idInput.value : '';
    var name = nameInput ? nameInput.value.trim() : '';
    var desc = descInput ? descInput.value.trim() : '';

    console.log('Edit submit - ID:', id, 'Name:', name, 'Desc:', desc);

    if (!id) { alert('Missing category ID'); return; }
    if (!name) { alert('Name is required'); return; }
    if (!desc) { alert('Description is required'); return; }

    // Build FormData
    var fd = new FormData();
    fd.append('action', 'edit_category');
    fd.append('id', id);
    fd.append('name', name);
    fd.append('description', desc);

    // Only add image if file selected
    if (imageInput && imageInput.files && imageInput.files.length > 0) {
      fd.append('image', imageInput.files[0]);
      console.log('Image added:', imageInput.files[0].name);
    } else {
      console.log('No image selected');
    }

    // Submit
    fetch('handle/handle-categoryTab.php', { method: 'POST', body: fd, credentials: 'same-origin' })
      .then(function (res) {
        console.log('Response status:', res.status);
        return res.json().catch(function () { return { ok: false, errors: ['Invalid JSON response'] }; });
      })
      .then(function (data) {
        console.log('Response data:', data);
        if (!data || data.ok !== true) {
          alert((data && data.errors && data.errors.join('\n')) || 'Failed to update category');
          return;
        }
        alert('Category updated successfully!');
        hideEditModal();
        window.performReload();
      })
      .catch(function (err) {
        console.error('Fetch error:', err);
        alert('Request failed: ' + err.message);
      });
  });

  function delete_category(id) {
    var fd = new FormData();
    fd.append('action', 'delete_category');
    fd.append('id', id);
    return fetch('handle/handle-categoryTab.php', { method: 'POST', body: fd, credentials: 'same-origin' })
      .then(function (res) { return res.json().catch(function () { return { ok: false, errors: ['Invalid JSON'] }; }); })
      .then(function (data) {
        if (!data || data.ok !== true) {
          alert((data && data.errors && data.errors.join('\n')) || 'Failed to delete category');
          return false;
        }
        return true;
      })
      .catch(function (err) { alert('Request failed: ' + err.message); return false; });
  }

  function ban_category(id) {
    var fd = new FormData();
    fd.append('action', 'ban_category');
    fd.append('id', id);
    return fetch('handle/handle-categoryTab.php', { method: 'POST', body: fd, credentials: 'same-origin' })
      .then(function (res) { return res.json().catch(function () { return { ok: false, errors: ['Invalid JSON'] }; }); })
      .then(function (data) {
        if (!data || data.ok !== true) {
          alert((data && data.errors && data.errors.join('\n')) || 'Failed to deactivate category');
          return false;
        }
        return true;
      })
      .catch(function (err) { alert('Request failed: ' + err.message); return false; });
  }
})();
