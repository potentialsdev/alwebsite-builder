<?php
require_once __DIR__ . '/session_security.php';
check_session_security();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AI SiteBuilder</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      padding: 0;
      background-color: #121212;
      color: white;
    }

    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 20px;
      background-color: #1a1a2b;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.5);
    }

    .logo {
      font-size: 24px;
      font-weight: bold;
      color: #00fff7;
    }

    .nav-buttons {
      display: flex;
      gap: 15px;
    }

    .nav-buttons button {
      padding: 10px 18px;
      border: none;
      border-radius: 8px;
      background: linear-gradient(90deg, #00fff7, #ff00ff);
      color: white;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.4);
    }

    .nav-buttons button:hover {
      background: linear-gradient(90deg, #ff00ff, #00fff7);
      transform: scale(1.03);
    }

    .nav-buttons form {
      margin: 0;
    }

    /* Modal Styles */
    .modal {
      display: none;
      position: fixed;
      z-index: 1000;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      overflow: auto;
      background-color: rgba(0, 0, 0, 0.7);
    }

    .modal-content {
      background-color: #1a1a2b;
      margin: 10% auto;
      padding: 30px;
      border-radius: 10px;
      width: 90%;
      max-width: 400px;
      box-shadow: 0 0 10px #00fff7;
    }

    .modal-content h3 {
      background: linear-gradient(90deg, #00fff7, #ff00ff);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      text-align: center;
      margin-bottom: 20px;
    }

    .modal-content input {
      width: 100%;
      padding: 12px;
      margin-bottom: 15px;
      border-radius: 6px;
      border: 1px solid #444;
      background: #19192a;
      color: white;
    }

    .modal-content button {
      width: 100%;
      padding: 12px;
      background: linear-gradient(90deg, #00fff7, #ff00ff);
      border: none;
      border-radius: 6px;
      color: white;
      font-weight: bold;
      cursor: pointer;
    }

    .close {
      color: white;
      float: right;
      font-size: 20px;
      cursor: pointer;
    }
  </style>
</head>

<body>

  <header class="header">
    <div class="logo"><a href="index.php" style="color: #00fff7; text-decoration:none;" >🌐 AI SiteBuilder</a></div>
    <div class="nav-buttons">
      <?php if (isset($_SESSION['user_id'])): ?>
        <form action="logout.php" method="POST">
          <button type="submit">Logout</button>
        </form>
      <?php else: ?>
        <button onclick="openModal('login')">Login</button>
        <button onclick="openModal('signup')">Signup</button>
      <?php endif; ?>
    </div>
  </header>

  <!-- ✅ MODAL START -->
  <div id="formModal" class="modal">
    <div class="modal-content">
      <span class="close" onclick="closeModal()">×</span>
      <h3 id="formTitle">Login</h3>
      <div id="formError" style="color:#f44336; text-align:center; margin-bottom:10px;"></div>

      <form id="dynamicForm" method="POST">
        <div id="nameField" style="display:none;">
          <input type="text" name="name" placeholder="Full Name" />
        </div>
        <input type="email" name="email" placeholder="Email" required />
        <input type="password" name="password" placeholder="Password" required />
        <button type="submit" id="submitBtn">Login</button>
      </form>

      <p id="toggleText" style="text-align:center; margin-top:15px;">
        Don't have an account? <a href="#" onclick="toggleForm()" style="color:#00fff7;">Sign Up</a>
      </p>
    </div>
  </div>
  <!-- ✅ MODAL END -->

  <script>
    const modal = document.getElementById('formModal');
    const title = document.getElementById('formTitle');
    const form = document.getElementById('dynamicForm');
    const nameField = document.getElementById('nameField');
    const submitBtn = document.getElementById('submitBtn');
    const errorBox = document.getElementById('formError');

    let formType = "login";

    function openModal(type) {
      formType = type;
      modal.style.display = 'block';
      title.innerText = type === 'signup' ? 'Sign Up' : 'Login';
      nameField.style.display = type === 'signup' ? 'block' : 'none';
      submitBtn.innerText = type === 'signup' ? 'Sign Up' : 'Login';
      errorBox.innerText = "";
      form.reset();
    }

    function closeModal() {
      modal.style.display = 'none';
      errorBox.innerText = "";
      form.reset();
    }

    window.onclick = function (event) {
      if (event.target === modal) {
        closeModal();
      }
    }

    form.addEventListener('submit', function (e) {
      e.preventDefault();

      const formData = new FormData(form);
      const endpoint = formType === 'signup' ? 'signup.php' : 'login.php';
      const urlParams = new URLSearchParams(window.location.search);
      const authRequired = urlParams.get('auth_required');

      fetch(endpoint, {
        method: 'POST',
        body: formData
      })
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            if (formType === 'signup') {
              errorBox.innerText = data.message || "✅ Signup successful. Please login.";
              setTimeout(() => openModal('login'), 1500);
            } else {
              const redirectTo = sessionStorage.getItem("redirectAfterLogin");
              if (authRequired) {
                window.location.href = 'builder.php';
              } else if (redirectTo) {
                sessionStorage.removeItem("redirectAfterLogin");
                window.location.href = redirectTo;
              } else if (data.role === 'admin') {
                window.location.href = 'admin/dashboard.php';
              } else {
                window.location.reload();
              }
            }
          } else {
            errorBox.innerText = data.message;
          }
        })
        .catch (() => {
        errorBox.innerText = "❌ Server error. Try again.";
      });
    });

    function toggleForm() {
      formType = formType === 'signup' ? 'login' : 'signup';
      openModal(formType);
      updateToggleText();
    }

    function updateToggleText() {
      const toggleText = document.getElementById('toggleText');
      if (formType === 'signup') {
        toggleText.innerHTML = `Already have an account? <a href="#" onclick="toggleForm()" style="color:#00fff7;">Login</a>`;
      } else {
        toggleText.innerHTML = `Don't have an account? <a href="#" onclick="toggleForm()" style="color:#00fff7;">Sign Up</a>`;
      }
    }

    // Call this inside openModal too
    function openModal(type) {
      formType = type;
      modal.style.display = 'block';
      title.innerText = type === 'signup' ? 'Sign Up' : 'Login';
      nameField.style.display = type === 'signup' ? 'block' : 'none';
      submitBtn.innerText = type === 'signup' ? 'Sign Up' : 'Login';
      errorBox.innerText = "";
      form.reset();
      updateToggleText(); // ✅ Update toggle link text
    }

  </script>

</body>

</html>