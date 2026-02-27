<?php
// 1. DATA VERWERKEN & OPSLAAN IN data.txt
$file = 'data.txt';
$count = 0;

// Lees huidige stand (als bestand bestaat)
if (file_exists($file)) {
    $count = (int)file_get_contents($file);
}

// Check of er echt op "Login" is geklikt
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $count++; // Verhoog de teller met 1
    file_put_contents($file, $count, LOCK_EX); // Sla op in data.txt
    
    // Vang de ingevulde data op (htmlspecialchars voorkomt XSS-hacks op je eigen demo)
    $capturedUser = htmlspecialchars($_POST['username']);
    $capturedPass = htmlspecialchars($_POST['password']);
} else {
    // Als iemand gewoon direct naar forms.php surft zonder in te loggen
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GEPHISHED!</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
  body { font-family: "Source Sans Pro", "Segoe UI", sans-serif; background-color: #ffffff; display: flex; justify-content: center; padding-top: 50px; height: 100vh; margin: 0; color: #333; }
  .login-container { width: 440px; padding: 20px; background: white; text-align: center; }
  
  #phishing-alert { animation: fadeIn 0.5s; }
  .hacked-title { color: #d93025; font-size: 28px; font-weight: bold; margin-bottom: 10px; }
  .data-box { background: #f8d7da; border: 1px solid #f5c6cb; padding: 20px; border-radius: 5px; color: #721c24; text-align: left; font-family: monospace; display: inline-block; width: 100%; box-sizing: border-box; margin-top: 20px;}
  .reveal-btn { cursor: pointer; margin-left: 10px; color: #555; font-size: 16px; }
  .reveal-btn:hover { color: #000; }
  @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
</style>
</head>
<body>

<div class="login-container">
    <div id="phishing-alert">
      <div class="hacked-title"><i class="fas fa-skull-crossbones"></i> GEPHISHED!</div>
      <p>Je gegevens zijn onderschept door de server.</p>
      
      <div class="data-box">
        <strong>Onderschepte invoer:</strong><br><br>
        
        User: <span style="font-weight:bold;"><?php echo $capturedUser; ?></span><br>
        Pass: <span id="show-pass">••••••••</span> 
        <i class="fas fa-eye reveal-btn" id="toggle-btn" title="Klik om wachtwoord te zien"></i>
      </div>
      
      <p style="font-size:12px; color:#666; margin-top:25px;">
        <em>Dit is een demonstratie. <a href="index.php" style="color:#318ba4;">Keer terug</a> om opnieuw te proberen.</em>
      </p>
    </div>
</div>

<script>
  // Het Javascript voor het oogje (werkt nu samen met de PHP data)
  const realPassword = "<?php echo addslashes($capturedPass); ?>";
  let isVisible = false;

  document.getElementById('toggle-btn').addEventListener('click', function() {
      const passField = document.getElementById('show-pass');
      const icon = document.getElementById('toggle-btn');

      if (isVisible) {
          passField.textContent = "••••••••";
          icon.classList.remove('fa-eye-slash');
          icon.classList.add('fa-eye');
          isVisible = false;
      } else {
          passField.textContent = realPassword;
          icon.classList.remove('fa-eye');
          icon.classList.add('fa-eye-slash');
          isVisible = true;
      }
  });
</script>

</body>
</html>