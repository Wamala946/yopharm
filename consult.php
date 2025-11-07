<?php

session_start();
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Consult a Doctor - YoPHAM</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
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
        .doctor-list {
            max-width: 1100px;
            margin: 40px auto 40px auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 2rem;
        }
        .doctor-card {
            background: #f8fdfc;
            border-radius: 18px;
            box-shadow: 0 8px 32px rgba(0,160,130,0.10);
            padding: 2rem 1.5rem 1.5rem 1.5rem;
            text-align: center;
            transition: box-shadow 0.3s, transform 0.3s;
            position: relative;
            border: 1.5px solid #e0f7fa;
        }
        .doctor-card:hover {
            box-shadow: 0 16px 48px rgba(0,160,130,0.18);
            transform: translateY(-4px) scale(1.03);
            border-color: #00a082;
        }
        .doctor-card img {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 1rem;
            border: 3px solid #00a082;
            box-shadow: 0 2px 8px rgba(0,160,130,0.07);
            background: #fff;
        }
        .doctor-card h3 {
            margin: 0.5rem 0 0.2rem 0;
            color: #008068;
            font-size: 1.2rem;
            font-weight: 700;
        }
        .doctor-card p {
            margin: 0.2rem 0 1rem 0;
            color: #555;
            font-size: 1rem;
        }
        .consult-btn {
            background: linear-gradient(135deg, #00a082, #008068);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            padding: 0.7rem 1.5rem;
            margin-top: 0.5rem;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0,160,130,0.07);
        }
        .consult-btn:hover {
            background: linear-gradient(135deg, #008068, #006d56);
            transform: translateY(-2px) scale(1.04);
        }
        h2 {
            text-align:center;
            color:#008068;
            margin-top:40px;
            font-size:2.2rem;
            font-weight:800;
            letter-spacing:1px;
        }
        @media (max-width: 600px) {
            .doctor-list {
                grid-template-columns: 1fr;
                padding: 0 0.5rem;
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
            .doctor-card img {
                width: 70px;
                height: 70px;
            }
            h2 {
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
            <a href="consult.php" class="menu-item active" title="Consult">
                <span>👨‍⚕️</span>
            </a>
            <div class="menu-label">Consult</div>
        </div>
    </div>
    <h2>Consult a Doctor</h2>
    <div class="doctor-list">
        <?php
        $stmt = $pdo->query("SELECT * FROM doctor");
        while ($doctor = $stmt->fetch()) {
            echo '<div class="doctor-card">';
            echo '<img src="images/' . htmlspecialchars($doctor['profile_image']) . '" alt="Doctor">';
            echo '<h3>' . htmlspecialchars($doctor['name']) . '</h3>';
            echo '<p>' . htmlspecialchars($doctor['specialization']) . '</p>';
            echo '<p><strong>Email:</strong> ' . htmlspecialchars($doctor['email']) . '<br><strong>Phone:</strong> ' . htmlspecialchars($doctor['phone']) . '</p>';
            echo '<button class="consult-btn" onclick="alert(\'Video/Voice call feature coming soon!\')">Consult Now</button>';
            echo '</div>';
        }
        ?>
    </div>
</body>
</html>