<?php
session_start();
require_once 'config/database.php';

// Fetch emergency procedures from database
try {
    $stmt = $pdo->query("SELECT * FROM emergency ORDER BY title");
    $emergencies = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Error fetching emergency information: " . $e->getMessage();
}

// Default emergency contacts if table is empty
$defaultContacts = [
    'National Emergency' => '911',
    'Police' => '112',
    'Fire Department' => '113',
    'Ambulance' => '114'
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emergency Procedures - Yopham</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .emergency-card {
            border-left: 4px solid #dc3545;
        }
        .contact-card {
            border-left: 4px solid #198754;
        }
        .warning-card {
            border-left: 4px solid #ffc107;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <?php include 'includes/header.php'; ?>

    <div class="container mt-5">
        <!-- Emergency Header -->
        <div class="row mb-4">
            <div class="col-12 text-center">
                <h1 class="text-danger">Emergency Procedures</h1>
                <p class="lead">Important information for medical emergencies</p>
                <div class="alert alert-danger">
                    <strong>⚠️ In case of life-threatening emergency, call your local emergency number immediately!</strong>
                </div>
            </div>
        </div>

        <!-- Emergency Contacts -->
        <div class="row mb-5">
            <div class="col-12">
                <h3 class="mb-3">Emergency Contacts</h3>
                <div class="row">
                    <?php foreach ($defaultContacts as $service => $number): ?>
                        <div class="col-md-3 col-6 mb-3">
                            <div class="card contact-card h-100">
                                <div class="card-body text-center">
                                    <h5 class="card-title"><?php echo $service; ?></h5>
                                    <h3 class="text-success"><?php echo $number; ?></h3>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Emergency Procedures -->
        <div class="row">
            <div class="col-12">
                <h3 class="mb-4">Emergency Procedures</h3>
                
                <?php if (isset($emergencies) && !empty($emergencies)): ?>
                    <div class="row">
                        <?php foreach ($emergencies as $emergency): ?>
                            <div class="col-lg-6 mb-4">
                                <div class="card emergency-card h-100">
                                    <div class="card-body">
                                        <h5 class="card-title"><?php echo htmlspecialchars($emergency['title']); ?></h5>
                                        <p class="card-text"><?php echo htmlspecialchars($emergency['description']); ?></p>
                                        
                                        <h6>Emergency Procedures:</h6>
                                        <p class="card-text"><?php echo nl2br(htmlspecialchars($emergency['procedures'])); ?></p>
                                        
                                        <?php if (!empty($emergency['warning_signs'])): ?>
                                            <div class="alert alert-warning warning-card">
                                                <strong>Warning Signs:</strong><br>
                                                <?php echo nl2br(htmlspecialchars($emergency['warning_signs'])); ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <!-- Default emergency procedures if database is empty -->
                    <div class="row">
                        <div class="col-lg-6 mb-4">
                            <div class="card emergency-card h-100">
                                <div class="card-body">
                                    <h5 class="card-title">Heart Attack</h5>
                                    <p class="card-text">A heart attack occurs when blood flow to the heart is blocked.</p>
                                    
                                    <h6>Emergency Procedures:</h6>
                                    <ol>
                                        <li>Call emergency services immediately</li>
                                        <li>Help the person sit down and rest</li>
                                        <li>Loosen tight clothing</li>
                                        <li>If prescribed, help them take their medication</li>
                                        <li>Monitor breathing and be prepared for CPR</li>
                                    </ol>
                                    
                                    <div class="alert alert-warning warning-card">
                                        <strong>Warning Signs:</strong><br>
                                        Chest pain, shortness of breath, nausea, cold sweat
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-6 mb-4">
                            <div class="card emergency-card h-100">
                                <div class="card-body">
                                    <h5 class="card-title">Choking</h5>
                                    <p class="card-text">When someone's airway is blocked by food or object.</p>
                                    
                                    <h6>Emergency Procedures:</h6>
                                    <ol>
                                        <li>Ask "Are you choking?"</li>
                                        <li>Perform abdominal thrusts (Heimlich maneuver)</li>
                                        <li>Call emergency if object doesn't dislodge</li>
                                        <li>If person becomes unconscious, begin CPR</li>
                                    </ol>
                                    
                                    <div class="alert alert-warning warning-card">
                                        <strong>Warning Signs:</strong><br>
                                        Inability to talk, difficulty breathing, coughing weakly, skin turning blue
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Important Notes -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="alert alert-info">
                    <h5>Important Notes:</h5>
                    <ul>
                        <li>Always call emergency services first in serious situations</li>
                        <li>Do not move injured persons unless necessary</li>
                        <li>Keep important medical information accessible</li>
                        <li>Know the location of the nearest hospital</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>