function showModal(id) {
  const modal = document.getElementById(id);
  modal.style.display = "block";
}

function closeModal(id) {
  const modal = document.getElementById(id);
  modal.style.display = "none";
}


function createAdmin() {
  const formdata = new FormData();
  formdata.append('action', 'create_admin');
  formdata.append('name', document.getElementById('admin-name').value);
  formdata.append('email', document.getElementById('admin-email').value);
  formdata.append('phone', document.getElementById('admin-phone').value);
  formdata.append('password', document.getElementById('admin-password').value);
  formdata.append('confirm', document.getElementById('admin-confirm-password').value);

  fetch('handle-admin.php', {
    method: 'POST',
    body: formdata
  })
  .then(response => response.json())
  .then(data => { 
    console.log("Server response:", data);
      return data;
  });
}

function deleteAdmin(id) {
  if (confirm("Are you sure you want to delete this admin?")) {
    const formdata = new FormData();
    formdata.append('action', 'delete_admin');
    formdata.append('id', id);

      fetch('handle-admin.php', {
      method: 'POST',
      body: formdata
    })
    .then(response => response.json())
    .then(data => { 
      console.log("Server response:", data);
        return data;
    });
  }
}