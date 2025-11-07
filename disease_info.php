<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diseases Information - Yopham</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2c7fb8;
            --secondary-color: #7fcdbb;
            --accent-color: #edf8b1;
            --dark-color: #253237;
            --light-color: #f8f9fa;
        }
        
        body {
            background-color: #f5f7fa;
            color: #333;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.8rem;
        }
        
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            overflow: hidden;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        
        .card-title {
            color: var(--primary-color);
            font-weight: 600;
            border-bottom: 2px solid var(--accent-color);
            padding-bottom: 10px;
        }
        
        .btn-outline-primary {
            border-color: var(--primary-color);
            color: var(--primary-color);
            transition: all 0.3s ease;
        }
        
        .btn-outline-primary:hover {
            background-color: var(--primary-color);
            color: white;
        }
        
        .page-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 2rem 0;
            border-radius: 0 0 20px 20px;
            margin-bottom: 2rem;
        }
        
        .search-box {
            position: relative;
        }
        
        .search-box i {
            position: absolute;
            left: 15px;
            top: 12px;
            color: #6c757d;
        }
        
        .search-box input {
            padding-left: 40px;
            border-radius: 30px;
        }
        
        .disease-card {
            animation: fadeIn 0.5s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .modal-header {
            background-color: var(--primary-color);
            color: white;
        }
        
        .medicine-item {
            border-left: 4px solid var(--secondary-color);
            padding-left: 15px;
            margin-bottom: 15px;
        }
        
        footer {
            background-color: var(--dark-color);
            color: white;
            padding: 2rem 0;
            margin-top: 3rem;
        }
        
        .symptom-tag {
            display: inline-block;
            background-color: var(--accent-color);
            padding: 3px 10px;
            border-radius: 20px;
            margin: 2px 5px 2px 0;
            font-size: 0.85rem;
        }
        
        .no-results {
            text-align: center;
            padding: 3rem;
            color: #6c757d;
        }
        
        .no-results i {
            font-size: 4rem;
            margin-bottom: 1rem;
            color: #dee2e6;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#"><i class="fas fa-heartbeat me-2"></i>Yopham</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#">Diseases</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Medicines</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Symptoms Checker</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">About</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <div class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="display-4">Diseases Information</h1>
                    <p class="lead">Learn about various diseases, their symptoms, and treatments</p>
                </div>
                <div class="col-md-4 text-center">
                    <i class="fas fa-book-medical display-1 opacity-75"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-4">
        <!-- Search Section -->
        <div class="row mb-5">
            <div class="col-md-8 mx-auto">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchDisease" class="form-control form-control-lg" placeholder="Search diseases by name, symptoms, or description...">
                </div>
            </div>
        </div>

        <!-- Diseases Grid -->
        <div class="row" id="diseasesContainer">
            <!-- Disease cards will be dynamically generated here -->
        </div>

        <!-- No Results Message -->
        <div id="noResults" class="no-results" style="display: none;">
            <i class="fas fa-search"></i>
            <h3>No diseases found</h3>
            <p>Try adjusting your search terms</p>
        </div>
    </div>

    <!-- Related Medicines Modal -->
    <div class="modal fade" id="medicinesModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Related Medicines for <span id="diseaseName"></span></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="medicinesModalBody">
                    <!-- Medicines will be loaded here -->
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5><i class="fas fa-heartbeat me-2"></i>Yopham</h5>
                    <p>Your trusted source for medical information and healthcare resources.</p>
                </div>
                <div class="col-md-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-light">Diseases Database</a></li>
                        <li><a href="#" class="text-light">Medicine Finder</a></li>
                        <li><a href="#" class="text-light">Symptom Checker</a></li>
                        <li><a href="#" class="text-light">Health Articles</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Contact Us</h5>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-envelope me-2"></i> info@yopham.com</li>
                        <li><i class="fas fa-phone me-2"></i> +1 (555) 123-4567</li>
                        <li><i class="fas fa-map-marker-alt me-2"></i> 123 Health St, Medical City</li>
                    </ul>
                </div>
            </div>
            <hr class="my-4 bg-light">
            <div class="text-center">
                <p>&copy; 2023 Yopham. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Sample disease data
        const diseases = [
            {
                id: 1,
                name: "Influenza (Flu)",
                description: "A viral infection that attacks your respiratory system — your nose, throat and lungs.",
                symptoms: "Fever, Muscle aches, Chills, Sweats, Headache, Dry cough, Shortness of breath, Tiredness, Runny nose",
                treatments: "Rest, Hydration, Antiviral medications"
            },
            {
                id: 2,
                name: "Hypertension",
                description: "A condition in which the force of the blood against the artery walls is too high.",
                symptoms: "Severe headaches, Nosebleed, Fatigue, Vision problems, Chest pain, Difficulty breathing",
                treatments: "Lifestyle changes, ACE inhibitors, Beta blockers, Diuretics"
            },
            {
                id: 3,
                name: "Diabetes Type 2",
                description: "A chronic condition that affects the way your body processes blood sugar (glucose).",
                symptoms: "Increased thirst, Frequent urination, Hunger, Fatigue, Blurred vision, Slow healing",
                treatments: "Metformin, Insulin therapy, Blood sugar monitoring, Diet and exercise"
            },
            {
                id: 4,
                name: "Asthma",
                description: "A condition in which your airways narrow and swell and may produce extra mucus.",
                symptoms: "Shortness of breath, Chest tightness, Wheezing, Coughing",
                treatments: "Inhaled corticosteroids, Bronchodilators, Leukotriene modifiers"
            },
            {
                id: 5,
                name: "Arthritis",
                description: "Inflammation of one or more joints, causing pain and stiffness that can worsen with age.",
                symptoms: "Joint pain, Stiffness, Swelling, Decreased range of motion",
                treatments: "NSAIDs, DMARDs, Corticosteroids, Physical therapy"
            },
            {
                id: 6,
                name: "Migraine",
                description: "A headache that can cause severe throbbing pain or a pulsing sensation, usually on one side of the head.",
                symptoms: "Throbbing pain, Sensitivity to light and sound, Nausea, Aura",
                treatments: "Triptans, NSAIDs, Anti-nausea medications, Preventive medications"
            }
        ];

        // Sample medicine data
        const medicines = {
            1: [
                { name: "Oseltamivir (Tamiflu)", description: "Antiviral medication that attacks the flu virus and prevents it from spreading in your body." },
                { name: "Zanamivir (Relenza)", description: "Inhaled antiviral drug that can help shorten the duration of flu symptoms." },
                { name: "Ibuprofen", description: "Helps relieve fever and muscle aches associated with the flu." }
            ],
            2: [
                { name: "Lisinopril", description: "ACE inhibitor that relaxes blood vessels to lower blood pressure." },
                { name: "Amlodipine", description: "Calcium channel blocker that relaxes blood vessels and increases blood flow." },
                { name: "Hydrochlorothiazide", description: "Diuretic that helps your body get rid of extra salt and water." }
            ],
            3: [
                { name: "Metformin", description: "Helps control blood sugar levels by reducing glucose production in the liver." },
                { name: "Insulin Glargine", description: "Long-acting insulin that helps control blood sugar throughout the day." },
                { name: "Sitagliptin", description: "Helps stimulate insulin release when blood sugar is high." }
            ],
            4: [
                { name: "Fluticasone (Flovent)", description: "Inhaled corticosteroid that reduces inflammation in the airways." },
                { name: "Albuterol (ProAir, Ventolin)", description: "Quick-relief inhaler that relaxes airway muscles during an asthma attack." },
                { name: "Montelukast (Singulair)", description: "Reduces inflammation and helps prevent asthma symptoms." }
            ],
            5: [
                { name: "Naproxen", description: "NSAID that reduces inflammation and relieves pain." },
                { name: "Methotrexate", description: "DMARD that suppresses the immune system to reduce joint damage." },
                { name: "Prednisone", description: "Corticosteroid that quickly reduces inflammation." }
            ],
            6: [
                { name: "Sumatriptan (Imitrex)", description: "Triptan medication that works by narrowing blood vessels in the brain." },
                { name: "Rizatriptan (Maxalt)", description: "Fast-acting triptan for acute migraine attacks." },
                { name: "Propranolol", description: "Beta blocker used for migraine prevention." }
            ]
        };

        // Function to render disease cards
        function renderDiseases(diseaseList) {
            const container = document.getElementById('diseasesContainer');
            const noResults = document.getElementById('noResults');
            
            if (diseaseList.length === 0) {
                container.innerHTML = '';
                noResults.style.display = 'block';
                return;
            }
            
            noResults.style.display = 'none';
            
            container.innerHTML = diseaseList.map(disease => `
                <div class="col-md-6 col-lg-4 mb-4 disease-card">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">${disease.name}</h5>
                            <p class="card-text">
                                <strong>Description:</strong> 
                                ${disease.description}
                            </p>
                            <p class="card-text">
                                <strong>Symptoms:</strong> 
                                ${disease.symptoms.split(', ').map(symptom => 
                                    `<span class="symptom-tag">${symptom}</span>`
                                ).join('')}
                            </p>
                        </div>
                        <div class="card-footer">
                            <button class="btn btn-outline-primary btn-sm" 
                                    onclick="showRelatedMedicines(${disease.id}, '${disease.name}')">
                                <i class="fas fa-pills me-1"></i> View Related Medicines
                            </button>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        // Function to show related medicines
        function showRelatedMedicines(diseaseId, diseaseName) {
            const diseaseMedicines = medicines[diseaseId] || [];
            const modalBody = document.getElementById('medicinesModalBody');
            const diseaseNameElement = document.getElementById('diseaseName');
            
            diseaseNameElement.textContent = diseaseName;
            
            if (diseaseMedicines.length === 0) {
                modalBody.innerHTML = `
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        No specific medicines found for this disease. Please consult a healthcare provider for treatment options.
                    </div>
                `;
            } else {
                modalBody.innerHTML = diseaseMedicines.map(medicine => `
                    <div class="medicine-item">
                        <h6 class="text-primary">${medicine.name}</h6>
                        <p class="mb-0">${medicine.description}</p>
                    </div>
                `).join('');
            }
            
            const medicinesModal = new bootstrap.Modal(document.getElementById('medicinesModal'));
            medicinesModal.show();
        }

        // Search functionality
        document.getElementById('searchDisease').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            
            if (searchTerm === '') {
                renderDiseases(diseases);
                return;
            }
            
            const filteredDiseases = diseases.filter(disease => {
                return disease.name.toLowerCase().includes(searchTerm) ||
                       disease.description.toLowerCase().includes(searchTerm) ||
                       disease.symptoms.toLowerCase().includes(searchTerm);
            });
            
            renderDiseases(filteredDiseases);
        });

        // Initialize the page with all diseases
        document.addEventListener('DOMContentLoaded', function() {
            renderDiseases(diseases);
        });
    </script>
</body>
</html>