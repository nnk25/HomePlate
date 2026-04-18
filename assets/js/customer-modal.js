(function(){
  function createModal(){
    var modal = document.createElement('div');
    modal.id = 'customerModal';
    modal.innerHTML = `
      <div class="modal-overlay" data-close="1"></div>
      <div class="modal-card">
        <div class="modal-header">
          <h3>Add Customer</h3>
          <button class="modal-close" data-close="1">×</button>
        </div>
        <form id="customerModalForm" class="modal-body">
          <input type="hidden" name="action" value="create_customer" />
          <div class="grid">
            <label>
              <span>First Name</span>
              <input type="text" name="first_name" required />
            </label>
            <label>
              <span>Last Name</span>
              <input type="text" name="last_name" required />
            </label>
            <label>
              <span>Email</span>
              <input type="email" name="email" required />
            </label>
            <label>
              <span>Phone (optional)</span>
              <input type="text" name="phone" />
            </label>
            <label>
              <span>Password</span>
              <input type="password" name="password" minlength="6" required />
            </label>
            <label>
              <span>Confirm Password</span>
              <input type="password" name="confirm" minlength="6" required />
            </label>
            <label class="full">
              <span>Profile Image (filename)</span>
              <input type="text" name="profile_image" placeholder="e.g., avatar.png" />
            </label>
          </div>
          <div class="modal-actions">
            <button type="button" class="btn-secondary" data-close="1">Cancel</button>
            <button type="submit" class="btn-primary">Create Customer</button>
          </div>
        </form>
      </div>
    `;
    document.body.appendChild(modal);
    return modal;
  }

  function ensureStyles(){
    if (document.getElementById('customerModalStyles')) return;
    var css = `
      #customerModal { position: fixed; inset: 0; display:none; z-index: 1000; }
      #customerModal.active { display:block; }
      #customerModal .modal-overlay { position:absolute; inset:0; background: rgba(0,0,0,0.45); }
      #customerModal .modal-card { position: relative; margin: 5vh auto; max-width: 720px; background: #fff; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); overflow: hidden; }
      #customerModal .modal-header { display:flex; align-items:center; justify-content: space-between; padding: 14px 16px; border-bottom: 1px solid #eee; }
      #customerModal .modal-header h3 { margin: 0; font-size: 1.1rem; }
      #customerModal .modal-close { border:none; background: transparent; font-size: 20px; cursor: pointer; }
      #customerModal .modal-body { padding: 16px; }
      #customerModal .grid { display: grid; grid-template-columns: repeat(2, minmax(220px, 1fr)); gap: 12px; }
      #customerModal .grid .full { grid-column: 1 / -1; }
      #customerModal label { display:flex; flex-direction: column; gap: 6px; font-size: 0.9rem; color: #333; }
      #customerModal input[type="text"],
      #customerModal input[type="email"],
      #customerModal input[type="password"] { height: 40px; padding: 8px 10px; border: 1px solid #ddd; border-radius: 6px; font-size: 0.95rem; }
      #customerModal .modal-actions { display:flex; justify-content: flex-end; gap: 10px; margin-top: 10px; }
      #customerModal .btn-primary, #customerModal .btn-secondary { display:inline-flex; align-items:center; justify-content:center; height: 38px; padding: 0 14px; border-radius: 6px; border: none; cursor: pointer; }
      #customerModal .btn-primary { background:#3BB44A; color:#fff; }
      #customerModal .btn-primary:hover { background:#3BB44A; }
      #customerModal .btn-secondary { background:#f3f4f6; color:#111827; }
      #customerModal .btn-secondary:hover { background:#e5e7eb; }
      @media (max-width: 640px) { #customerModal .grid { grid-template-columns: 1fr; } #customerModal .modal-card { margin: 0; min-height: 100vh; border-radius: 0; } }
    `;
    var style = document.createElement('style');
    style.id = 'customerModalStyles';
    style.textContent = css;
    document.head.appendChild(style);
  }

  function openModal(){
    ensureStyles();
    var modal = document.getElementById('customerModal') || createModal();
    modal.classList.add('active');
  }

  function closeModal(){
    var modal = document.getElementById('customerModal');
    if (modal) modal.classList.remove('active');
  }

  document.addEventListener('click', function(e){
    var t = e.target;
    if (t && t.id === 'btn-add-customer') { openModal(); }
    if (t && t.dataset && t.dataset.close) { closeModal(); }
  });

  document.addEventListener('submit', function(e){
    var form = e.target;
    if (!form || form.id !== 'customerModalForm') return;
    e.preventDefault();
    if(window.Validator){
      if(!window.Validator.validateForm(form)) return;
    }
    var fd = new FormData(form);
    fetch('handle-customer.php', { method: 'POST', body: fd, credentials: 'same-origin' })
      .then(function(res){ return res.json().catch(function(){ return { ok:false, errors:['Invalid JSON'] }; }); })
      .then(function(data){
        if (!data || data.ok !== true) {
          alert((data && data.errors && data.errors.join('\n')) || 'Failed to create customer');
          return;
        }
        closeModal();
        // Reload to show the new row in the table
        window.location.href = 'users.php?tab=customer';
      })
      .catch(function(err){ alert('Request failed: ' + err.message); });
  });
})();
