document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("user-form");
  const userList = document.getElementById("user-list");
  const messageBox = document.getElementById("form-message");
  let editId = null;

  loadUsers();

  form.addEventListener("submit", function (e) {
    e.preventDefault();
    const formData = new FormData(form);
    const xhr = new XMLHttpRequest();

    let url = "ajax/submit.php";
    if (editId) {
      url = "ajax/edit.php";
      formData.append("id", editId);
    }

    xhr.open("POST", url, true);
    xhr.onload = function () {
      if (xhr.status === 200) {
        const data = JSON.parse(xhr.responseText);
        if (data.success) {
          if (editId) {
            messageBox.textContent = "User updatd!";
          } else {
            messageBox.textContent = "User saved successfully!";
          }
          form.reset();
          editId = null;
          loadUsers();
          messageBox.style.display = "block";
          setTimeout(() => {
            messageBox.style.display = "none";
          }, 3000);
        } else if (data.message) {
          alert(data.message);
        } else if (data.errors) {
          alert(data.errors.join("\n"));
        }
      } else {
        console.error("Submit Error:", xhr.statusText);
      }
    };
    xhr.send(formData);
  });

  function loadUsers() {
    const xhr = new XMLHttpRequest();
    xhr.open("GET", "list.php", true);
    xhr.onload = function () {
      if (xhr.status === 200) {
        userList.innerHTML = xhr.responseText;
      } else {
        console.error("List Load Error:", xhr.statusText);
      }
    };
    xhr.send();
  }

  window.editUser = function (id, name, email, age, gender) {
    form.name.value = name;
    form.email.value = email;
    form.age.value = age;
    form.gender.value = gender;
    editId = id;
  };

  window.deleteUser = function (id) {
    if (!confirm("Are you sure you want to delete this user?")) {
      return;
    }

    const xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/delete.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.onload = function () {
      if (xhr.status === 200) {
        const data = JSON.parse(xhr.responseText);
        if (data.success) {
          loadUsers();
          messageBox.style.display = "block";
          setTimeout(() => {
            messageBox.style.display = "none";
          }, 3000);
          messageBox.textContent = "User has been deleted!";
        } else {
          alert(data.message);
        }
      } else {
        console.error("Delete Error:", xhr.statusText);
      }
    };
    xhr.send("id=" + encodeURIComponent(id));
  };
});
