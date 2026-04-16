<?php session_start();
include 'config/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Anika Clothing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://accounts.google.com/gsi/client" async defer></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/anika.css">
    
    <style>
        body { 
            background: var(--cream);
            font-family: 'Inter', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            background-image: radial-gradient(rgba(238,220,199,.55) 1px, transparent 1px);
            background-size: 30px 30px;
        }

        .login-card { 
            border-radius: 30px; 
            border: 1px solid rgba(238,220,199,0.65); 
            padding: 60px 40px;
            background: #ffffff;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08) !important;
            max-width: 420px;
            width: 100%;
        }

        .brand-name {
            font-size: 2.8rem;
            letter-spacing: -1.5px;
            color: var(--text);
            margin-bottom: 5px;
            font-weight: 900;
        }

        .tagline {
            font-weight: 300;
            letter-spacing: 3px;
            text-transform: uppercase;
            font-size: 0.75rem;
            color: #888;
            margin-bottom: 40px;
        }

        .google-section {
            background: #f9f9f9;
            padding: 30px;
            border-radius: 20px;
            margin-bottom: 25px;
        }

        .btn-guest {
            color: #aaa;
            font-size: 0.85rem;
            transition: 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 700;
        }

        .btn-guest:hover { color: var(--text); }
    </style>
</head>
<body>

    <div class="login-card text-center">
        <div class="brand-name">ANIKA</div>
        <div class="tagline">Established 2026</div>
        
        <div class="google-section shadow-sm">
            <h6 class="fw-bold mb-3" style="font-size: 0.9rem;">Sign in to explore</h6>
            
            <div id="g_id_onload"
                 data-client_id="585910788926-cokc939mvu3tofv53ce36s18s9tj62of.apps.googleusercontent.com"
                 data-callback="handleCredentialResponse">
            </div>
            
            <div class="g_id_signin d-flex justify-content-center" 
                 data-type="standard" 
                 data-shape="pill" 
                 data-theme="filled_black" 
                 data-size="large" 
                 data-text="continue_with" 
                 data-width="280">
            </div>
        </div>

        <p class="text-muted mb-4" style="font-size: 0.8rem; line-height: 1.6;">
            Access our premium denim collection <br> using your institutional Google account.
        </p>
        
        <a href="index.php" class="text-decoration-none btn-guest">← Browse as Guest</a>
    </div>

    <script>
    function handleCredentialResponse(response) {
        window.location.href = "auth.php?token=" + response.credential;
    }
    </script>
</body>
</html>