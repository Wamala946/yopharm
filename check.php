
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Symptom Checker - YoPHAM</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto:400,700&display=swap">
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: #fff;
            font-family: 'Roboto', Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .menu-bar {
            position: sticky;
            top: 0;
            z-index: 100;
            display: flex;
            justify-content: center;
            align-items: flex-end;
            gap: 2.5rem;
            background: rgba(255,255,255,0.95);
            box-shadow: 0 8px 32px rgba(0,160,130,0.10);
            padding: 1.2rem 0 0.7rem 0;
            border-radius: 0 0 32px 32px;
        }
        .menu-item {
            width: 62px;
            height: 62px;
            background: linear-gradient(135deg, #00a082, #008068);
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 4px 16px rgba(0,160,130,0.13);
            transition: background 0.3s, transform 0.3s, box-shadow 0.3s;
            border: 3px solid #fff;
            position: relative;
        }
        .menu-item:hover, .menu-item.active {
            background: linear-gradient(135deg, #008068, #006d56);
            transform: scale(1.12) translateY(-4px);
            box-shadow: 0 8px 32px rgba(0,160,130,0.22);
        }
        .menu-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #008068;
            text-align: center;
            margin-top: 0.5rem;
            letter-spacing: 0.5px;
        }
        .menu-group {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .card-symptom {
            max-width: 420px;
            width: 100%;
            margin: 60px auto 40px auto;
            background: #f8fdfc;
            border-radius: 20px;
            box-shadow: 0 12px 40px rgba(0,160,130,0.18);
            padding: 2.5rem 2rem 2rem 2rem;
            text-align: center;
            animation: fadeInUp 0.8s cubic-bezier(.39,.575,.565,1.000);
            border: 1.5px solid #e0f7fa;
        }
        @keyframes fadeInUp {
            0% { opacity: 0; transform: translateY(40px);}
            100% { opacity: 1; transform: translateY(0);}
        }
        .card-symptom h2 {
            color: #008068;
            margin-bottom: 1.2rem;
            font-size: 2rem;
            font-weight: 700;
            letter-spacing: 1px;
        }
        .card-symptom textarea {
            width: 100%;
            border-radius: 10px;
            border: 1.5px solid #00a082;
            padding: 1rem;
            margin-bottom: 1.2rem;
            font-size: 1.05rem;
            resize: vertical;
            transition: border-color 0.3s;
            box-shadow: 0 2px 8px rgba(0,160,130,0.07);
        }
        .card-symptom textarea:focus {
            border-color: #008068;
            outline: none;
        }
        .card-symptom button {
            background: linear-gradient(135deg, #00a082, #008068);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            padding: 0.85rem 2.2rem;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 16px rgba(0, 160, 130, 0.13);
        }
        .card-symptom button:hover {
            background: linear-gradient(135deg, #008068, #006d56);
            transform: translateY(-2px) scale(1.04);
        }
        #aiResponse {
            margin-top: 1.2em;
            color: #008068;
            background: #f6fffa;
            border-radius: 10px;
            padding: 1.1em;
            min-height: 40px;
            font-size: 1.05rem;
            box-shadow: 0 2px 8px rgba(0,160,130,0.07);
            transition: background 0.3s;
        }
        @media (max-width: 600px) {
            .card-symptom {
                padding: 1.2rem 0.5rem;
                margin: 30px auto 20px auto;
            }
            .menu-bar {
                gap: 1rem;
                padding: 0.7rem 0 0.4rem 0;
                border-radius: 0 0 18px 18px;
            }
            .menu-item {
                width: 44px;
                height: 44px;
                font-size: 1.3rem;
            }
            .card-symptom h2 {
                font-size: 1.3rem;
            }
        }
    </style>
</head>
<body>
    <!-- Amazing Floating Menu Bar -->
    <div class="menu-bar">
        <div class="menu-group">
            <a href="index.php" class="menu-item" title="Home">
                <span>🏠</span>
            </a>
            <div class="menu-label">Home</div>
        </div>
        <div class="menu-group">
            <a href="phamacy.php" class="menu-item" title="Pharmacy">
                <span>💊</span>
            </a>
            <div class="menu-label">Pharmacy</div>
        </div>
        <div class="menu-group">
            <a href="consult.php" class="menu-item" title="Consult">
                <span>👨‍⚕️</span>
            </a>
            <div class="menu-label">Consult</div>
        </div>
        <div class="menu-group">
            <a href="check.php" class="menu-item active" title="Symptom Checker">
                <span>🔍</span>
            </a>
            <div class="menu-label">Symptoms</div>
        </div>
    </div>
    <h2 style="text-align:center; color:#008068; margin-top:40px; font-size:2.2rem; font-weight:800; letter-spacing:1px;">AI Symptom Checker</h2>
    <div class="card-symptom">
        <textarea id="aiQuestion" rows="3" placeholder="Describe your symptoms..."></textarea>
        <br>
        <button onclick="askAI()">Check Symptoms</button>
        <div id="aiResponse"></div>
    </div>
    <script>
    function askAI() {
        const question = document.getElementById('aiQuestion').value;
        if (!question.trim()) return;
        document.getElementById('aiResponse').textContent = "Thinking...";
        fetch('ai_chat.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'question=' + encodeURIComponent(question)
        })
        .then(response => response.text())
        .then(data => {
            document.getElementById('aiResponse').innerHTML = data;
        })
        .catch(() => {
            document.getElementById('aiResponse').textContent = "Sorry, something went wrong.";
        });
    }
    </script>
</body>
</html>