<?php
// API GEDEELTE: Als javascript om de data vraagt, stuur we enkel het getal terug.
if (isset($_GET['api'])) {
    header('Content-Type: application/json');
    $count = file_exists('data.txt') ? (int)file_get_contents('data.txt') : 0;
    echo json_encode(['hits' => $count]);
    exit();
}

// Mocht het bestand nog niet bestaan, maak het aan met 0
if (!file_exists('data.txt')) {
    file_put_contents('data.txt', '0');
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Hackathon Live Tracker</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #121212; color: #0f0; text-align: center; padding-top: 80px; margin: 0;}
        h1 { color: #ffffff; font-size: 40px; margin-bottom: 10px;}
        .subtitle { color: #666; font-size: 16px; margin-bottom: 40px; }
        .counter-box { background: #1e1e1e; border: 2px solid #333; border-radius: 10px; display: inline-block; padding: 40px 100px; box-shadow: 0 0 30px rgba(255, 0, 0, 0.15); }
        .box-title { font-size: 18px; color: #aaa; margin-bottom: 15px; text-transform: uppercase; letter-spacing: 2px; }
        #hit-count { font-size: 140px; font-weight: bold; color: #ff3333; margin: 0; line-height: 1; text-shadow: 0 0 15px rgba(255, 51, 51, 0.6); transition: transform 0.2s;}
        
        /* Animatie als getal verhoogt */
        .pulse { transform: scale(1.1); color: #ff0000 !important; text-shadow: 0 0 30px rgba(255, 0, 0, 1) !important; }
        
        .status { color: #555; margin-top: 40px; font-size: 14px; font-family: monospace; }
        .dot { display: inline-block; width: 10px; height: 10px; background: #0f0; border-radius: 50%; margin-right: 5px; animation: blink 1.5s infinite; }
        @keyframes blink { 0% { opacity: 0.2; } 50% { opacity: 1; } 100% { opacity: 0.2; } }
    </style>
</head>
<body>
    <h1>💀 Live Phishing Tracker 💀</h1>
    <div class="subtitle">PHP Backend Monitor</div>
    
    <div class="counter-box">
        <div class="box-title">Gecompromitteerde Accounts</div>
        <div id="hit-count">0</div>
    </div>

    <script>
        // Vraag elke seconde de nieuwe stand op (via dashboard.php?api=1)
        setInterval(() => {
            fetch('dashboard.php?api=1')
                .then(response => response.json())
                .then(data => {
                    const counterElement = document.getElementById('hit-count');
                    
                    // Als het getal anders is, speel dan animatie af
                    if(parseInt(counterElement.innerText) !== data.hits) {
                        counterElement.innerText = data.hits;
                        counterElement.classList.add('pulse');
                        setTimeout(() => counterElement.classList.remove('pulse'), 300);
                    } else {
                        counterElement.innerText = data.hits;
                    }
                })
                .catch(error => console.error('Fout bij ophalen data:', error));
        }, 1000); 
    </script>
</body>
</html>
