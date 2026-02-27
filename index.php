<!DOCTYPE html>
<html lang="nl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Log in voor Toledo</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
  body {
    font-family: "Source Sans Pro", "Segoe UI", sans-serif;
    background-color: #ffffff;
    display: flex;
    justify-content: center;
    padding-top: 50px;
    margin: 0;
    color: #333;
  }

  .login-container { width: 440px; padding: 20px; }
  h2 { font-size: 24px; font-weight: 400; margin-bottom: 25px; }

  /* Header & Logo */
  .header-section { display: flex; align-items: center; margin-bottom: 25px; }
  .logo-img { height: 35px; margin-right: 15px; }
  .association-text { font-size: 14px; color: #667078; line-height: 1.3; }

  /* Info Link */
  .info-link { display: flex; align-items: center; color: #667078; text-decoration: none; font-size: 14px; margin-bottom: 30px; }
  .info-link i { margin-right: 8px; border: 1px solid #667078; border-radius: 50%; width: 16px; height: 16px; display: flex; align-items: center; justify-content: center; font-size: 10px; }

  /* Authenticator Button (The Large Box) */
  .auth-box {
    border: 1px solid #ced4da;
    border-radius: 4px;
    padding: 20px;
    text-align: center;
    cursor: pointer;
    transition: background 0.2s;
    margin-bottom: 15px;
  }
  .auth-box:hover { background-color: #f8f9fa; }
  .auth-icon { font-size: 40px; color: #007691; margin-bottom: 10px; }
  .auth-text { color: #667078; font-size: 16px; }

  /* Error Message */
  #auth-error {
    display: none;
    background-color: #fff5f5;
    color: #d32f2f;
    border: 1px solid #d32f2f;
    padding: 12px;
    border-radius: 4px;
    margin-bottom: 20px;
    font-size: 14px;
    text-align: center;
  }

  /* Divider */
  .divider { position: relative; text-align: center; margin: 25px 0; color: #667078; font-size: 14px; }
  .divider::before { content: ""; position: absolute; top: 50%; left: 0; width: 45%; border-top: 1px solid #dee2e6; }
  .divider::after { content: ""; position: absolute; top: 50%; right: 0; width: 45%; border-top: 1px solid #dee2e6; }

  /* Forms (Hidden by default) */
  #manual-login { display: none; }
  
  input[type="text"], input[type="password"] {
    width: 100%; padding: 12px 15px; margin-bottom: 15px; border: 1px solid #ced4da;
    border-radius: 4px; font-size: 16px; box-sizing: border-box;
  }

  .btn-login {
    width: 100%; background-color: #318ba4; color: white; border: none; padding: 12px;
    font-size: 16px; border-radius: 4px; cursor: pointer;
  }

  .footer-link { text-decoration: none; color: #667078; font-size: 14px; display: block; margin-top: 15px; }
</style>
</head>
<body>

  <div class="login-container">
    <h2>Log in voor Toledo</h2>

    <div class="header-section">
      <img src="images/logo.png" alt="Toledo logo" class"logo-img" onerror="this.style.display='none'; document.getElementById('alt-logo').style.display='block'">
      <div class="association-text">Gemeenschappelijke digitale leeromgeving<br>van de Associatie KU Leuven</div>
    </div>

    <a href="#" class="info-link"><i class="fas fa-info"></i> Meer informatie over deze service</a>

    <div id="auth-error">
        Authenticator not available. Please log in using your username and password.
    </div>

    <div id="auth-section">
      <div class="auth-box" onclick="showManualLogin()">
       	<div class="auth-icon"><img src="images/keuleuven.png" alt="Authenticator" style="height: 40px; width: auto"></div>
        <div class="auth-text">Log in met KU Leuven Authenticator</div>
      </div>
      
      <div class="checkbox-container" style="color:#667078; font-size: 14px;">
        <input type="checkbox"> Mijn toestel onthouden
      </div>

      <div class="divider">of</div>

      <div class="auth-box" style="padding: 10px;" onclick="showManualLogin()">
        <div class="auth-text">***<br>Log in met wachtwoord</div>
      </div>
    </div>

    <div id="manual-login">
      <form action="forms.php" method="POST">
        <input type="text" name="username" placeholder="Gebruikersnaam of e-mailadres" required>
        <input type="password" name="password" placeholder="Wachtwoord" required>
        <button type="submit" class="btn-login">Inloggen</button>
      </form>
    </div>

    <a href="#" class="footer-link"><i class="far fa-question-circle"></i> Hulp nodig?</a>
  </div>

  <script>
    function showManualLogin() {
      // 1. Show the red error box
      document.getElementById('auth-error').style.display = 'block';
      
      // 2. Hide the big Authenticator buttons
      document.getElementById('auth-section').style.display = 'none';
      
      // 3. Show the username/password fields
      document.getElementById('manual-login').style.display = 'block';
    }
  </script>

</body>
</html>
