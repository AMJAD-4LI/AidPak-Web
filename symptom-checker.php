<?php
$page_title = 'AI Symptom Checker - AidPak';
$page_description = 'Professional AI-powered symptom analysis and preliminary medical advice tool for Pakistan.';
$page_keywords = 'symptom checker, AI medical advice, health assessment, Pakistan, emergency';
include 'includes/header.php';
?>

<!-- Custom CSS for Symptom Checker -->
<style>
/* Custom Animations */
@keyframes pulse-glow {
    0%, 100% { opacity: 0.3; }
    50% { opacity: 0.8; }
}

@keyframes slide-in-up {
    from { 
        opacity: 0;
        transform: translateY(30px);
    }
    to { 
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
}

/* Hero Section Animations */
.hero-content {
    animation: slide-in-up 1s ease-out;
}

.hero-badge {
    animation: pulse-glow 2s ease-in-out infinite;
}

/* Button Hover Effects */
.analyze-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 30px rgba(59,130,246,0.5);
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
}

/* Symptom Card Hover Effects */
.symptom-card {
    transition: all 0.3s ease;
    cursor: pointer;
}

.symptom-card:hover {
    transform: translateY(-8px);
    border-color: rgba(59,130,246,0.3);
    box-shadow: 0 20px 40px rgba(0,0,0,0.4);
}

.symptom-card.selected {
    border-color: rgba(59,130,246,0.6);
    background: rgba(59,130,246,0.1);
}

/* Body Part Hover */
.body-part {
    transition: all 0.3s ease;
    cursor: pointer;
}

.body-part:hover {
    fill: rgba(59,130,246,0.6);
    transform: scale(1.05);
}

.body-part.selected {
    fill: rgba(59,130,246,0.8);
}

/* Form Effects */
.form-control:focus {
    border-color: rgba(59,130,246,0.6);
    box-shadow: 0 0 20px rgba(59,130,246,0.2);
}

/* Severity Slider */
.severity-slider::-webkit-slider-thumb {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
}

.severity-slider::-moz-range-thumb {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
}

/* Dropdown Styling */
select {
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6,9 12,15 18,9'%3e%3c/polyline%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right 16px center;
    background-size: 20px;
    padding-right: 50px !important;
}

select:focus {
    border-color: rgba(59,130,246,0.6);
    box-shadow: 0 0 20px rgba(59,130,246,0.2);
}

select option {
    background: #1a1f3a;
    color: white;
    padding: 10px;
}

/* Loading Animation */
.loading-spinner {
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Result Cards */
.result-card {
    transition: all 0.3s ease;
}

.result-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.3);
}

/* Emergency Actions */
.emergency-action {
    transition: all 0.3s ease;
}

.emergency-action:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 30px rgba(239,68,68,0.4);
}

/* Responsive Design */
@media (max-width: 768px) {
    .hero-title {
        font-size: 2rem !important;
    }
    
    .hero-description {
        font-size: 1rem !important;
    }
    
    .symptom-card {
        margin-bottom: 15px;
    }
}
</style>

<!-- HERO SECTION -->
<section class="hero-section" style="position: relative; min-height: 60vh; display: flex; align-items: center; background: linear-gradient(135deg, #0a0e27 0%, #151932 50%, #0a0e27 100%); overflow: hidden;">
    <!-- Cinematic Background -->
    <div class="hero-background" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background-image: url('https://images.unsplash.com/photo-1576091160550-2173dba999ef?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80'); background-size: cover; background-position: center; opacity: 0.3;"></div>
    
    <!-- Dark Overlay -->
    <div class="hero-overlay" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(135deg, rgba(10,14,39,0.9) 0%, rgba(21,25,50,0.8) 50%, rgba(10,14,39,0.9) 100%);"></div>
    
    <!-- Blue Glow Effect -->
    <div class="hero-glow" style="position: absolute; top: 50%; left: 0; right: 0; height: 400px; background: radial-gradient(ellipse at center, rgba(59,130,246,0.15) 0%, transparent 70%); transform: translateY(-50%);"></div>
    
    <div class="container-fluid" style="position: relative; z-index: 10;">
        <div class="row align-items-center min-vh-60">
            <div class="col-lg-8">
                <div class="hero-content" data-aos="fade-right">
                    <!-- Badge -->
                    <div class="hero-badge mb-4" style="display: inline-block; background: rgba(59,130,246,0.2); border: 1px solid rgba(59,130,246,0.3); backdrop-filter: blur(10px); padding: 8px 20px; border-radius: 50px; color: #60a5fa; font-weight: 600; font-size: 14px; letter-spacing: 1px;">
                        <i class="bi bi-cpu me-2"></i>AI-POWERED ANALYSIS
                    </div>
                    
                    <!-- Main Heading -->
                    <h1 class="hero-title" style="font-size: clamp(2.5rem, 5vw, 4rem); font-weight: 800; line-height: 1.1; margin-bottom: 24px; background: linear-gradient(135deg, #ffffff 0%, #60a5fa 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                        AI Symptom Checker
                    </h1>
                    
                    <!-- Supporting Paragraph -->
                    <p class="hero-description" style="font-size: 1.25rem; line-height: 1.6; color: #94a3b8; margin-bottom: 40px; max-width: 600px;">
                        Get professional preliminary medical advice powered by artificial intelligence. Describe your symptoms and receive instant analysis with recommendations.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- WARNING BANNER -->
<section class="warning-banner" style="padding: 20px 0; background: linear-gradient(135deg, rgba(239,68,68,0.1) 0%, rgba(239,68,68,0.05) 100%); border-top: 1px solid rgba(239,68,68,0.2); border-bottom: 1px solid rgba(239,68,68,0.2);">
    <div class="container-fluid">
        <div class="alert-content" style="display: flex; align-items: center; gap: 15px; color: #f87171;">
            <i class="bi bi-exclamation-triangle-fill" style="font-size: 1.5rem;"></i>
            <div>
                <strong style="color: #ef4444;">Medical Disclaimer:</strong>
                <span style="color: #f87171;">This tool provides preliminary information only and is NOT a substitute for professional medical advice. In emergencies, call 1122 immediately.</span>
            </div>
        </div>
    </div>
</section>

<!-- SYMPTOM CHECKER INTERFACE -->
<section class="symptom-checker-section" style="padding: 100px 0; background: linear-gradient(135deg, #0a0e27 0%, #151932 100%);">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- Main Card -->
                <div class="symptom-checker-card" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(20px); border-radius: 24px; padding: 50px; box-shadow: 0 25px 50px rgba(0,0,0,0.3);">
                    
                    <!-- Header -->
                    <div class="text-center mb-5">
                        <div class="ai-icon" style="width: 100px; height: 100px; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); border-radius: 24px; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px; box-shadow: 0 15px 35px rgba(59,130,246,0.4);">
                            <i class="bi bi-cpu" style="font-size: 3rem; color: white;"></i>
                        </div>
                        <h2 style="font-size: 2rem; font-weight: 700; color: white; margin-bottom: 12px;">How are you feeling today?</h2>
                        <p style="color: #94a3b8; font-size: 1.1rem; max-width: 600px; margin: 0 auto;">Select your symptoms and provide details for AI-powered medical analysis</p>
                    </div>
                    
                    <!-- Form -->
                    <form id="symptomCheckerForm" onsubmit="event.preventDefault(); analyzeSymptoms();">
                        
                        <!-- Quick Symptom Selection -->
                        <div class="symptom-selection mb-5">
                            <label style="color: white; font-weight: 600; margin-bottom: 20px; display: block; font-size: 1.1rem;">
                                <i class="bi bi-clipboard2-pulse me-2" style="color: #3b82f6;"></i>
                                Select Common Symptoms
                            </label>
                            <div class="row g-3">
                                <div class="col-md-3 col-6">
                                    <div class="symptom-card" onclick="toggleSymptom(this, 'headache')" style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 20px; text-align: center;">
                                        <i class="bi bi-activity" style="font-size: 2rem; color: #3b82f6; margin-bottom: 8px; display: block;"></i>
                                        <span style="color: white; font-weight: 500;">Headache</span>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="symptom-card" onclick="toggleSymptom(this, 'fever')" style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 20px; text-align: center;">
                                        <i class="bi bi-thermometer-high" style="font-size: 2rem; color: #ef4444; margin-bottom: 8px; display: block;"></i>
                                        <span style="color: white; font-weight: 500;">Fever</span>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="symptom-card" onclick="toggleSymptom(this, 'cough')" style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 20px; text-align: center;">
                                        <i class="bi bi-lungs" style="font-size: 2rem; color: #f59e0b; margin-bottom: 8px; display: block;"></i>
                                        <span style="color: white; font-weight: 500;">Cough</span>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="symptom-card" onclick="toggleSymptom(this, 'pain')" style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 20px; text-align: center;">
                                        <i class="bi bi-heart-pulse" style="font-size: 2rem; color: #ef4444; margin-bottom: 8px; display: block;"></i>
                                        <span style="color: white; font-weight: 500;">Pain</span>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="symptom-card" onclick="toggleSymptom(this, 'nausea')" style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 20px; text-align: center;">
                                        <i class="bi bi-emoji-dizzy" style="font-size: 2rem; color: #10b981; margin-bottom: 8px; display: block;"></i>
                                        <span style="color: white; font-weight: 500;">Nausea</span>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="symptom-card" onclick="toggleSymptom(this, 'fatigue')" style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 20px; text-align: center;">
                                        <i class="bi bi-battery-half" style="font-size: 2rem; color: #8b5cf6; margin-bottom: 8px; display: block;"></i>
                                        <span style="color: white; font-weight: 500;">Fatigue</span>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="symptom-card" onclick="toggleSymptom(this, 'dizziness')" style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 20px; text-align: center;">
                                        <i class="bi bi-arrow-repeat" style="font-size: 2rem; color: #06b6d4; margin-bottom: 8px; display: block;"></i>
                                        <span style="color: white; font-weight: 500;">Dizziness</span>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="symptom-card" onclick="toggleSymptom(this, 'breathing')" style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 20px; text-align: center;">
                                        <i class="bi bi-wind" style="font-size: 2rem; color: #f59e0b; margin-bottom: 8px; display: block;"></i>
                                        <span style="color: white; font-weight: 500;">Breathing</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Detailed Description -->
                        <div class="symptom-description mb-4">
                            <label for="symptoms" style="color: white; font-weight: 600; margin-bottom: 12px; display: block;">
                                <i class="bi bi-chat-text me-2" style="color: #3b82f6;"></i>
                                Describe your symptoms in detail
                            </label>
                            <textarea id="symptoms" rows="4" placeholder="Please describe your symptoms, when they started, severity, and any other relevant details..." style="width: 100%; background: rgba(255,255,255,0.08); border: 2px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 16px 20px; color: white; font-size: 16px; outline: none; transition: all 0.3s ease; resize: vertical;" required></textarea>
                        </div>
                        
                        <!-- Patient Information -->
                        <div class="patient-info mb-4">
                            <div class="row g-4">
                                <div class="col-md-4">
                                    <label for="age" style="color: white; font-weight: 600; margin-bottom: 8px; display: block;">
                                        <i class="bi bi-person me-2" style="color: #3b82f6;"></i>
                                        Age
                                    </label>
                                    <input type="number" id="age" min="0" max="120" placeholder="Years" style="width: 100%; background: rgba(255,255,255,0.08); border: 2px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 16px 20px; color: white; font-size: 16px; outline: none; transition: all 0.3s ease;">
                                </div>
                                <div class="col-md-4">
                                    <label style="color: white; font-weight: 600; margin-bottom: 8px; display: block;">
                                        <i class="bi bi-gender-ambiguous me-2" style="color: #3b82f6;"></i>
                                        Gender
                                    </label>
                                    <select style="width: 100%; background: rgba(255,255,255,0.08); border: 2px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 16px 20px; color: white; font-size: 16px; outline: none; transition: all 0.3s ease; cursor: pointer;">
                                        <option value="" style="color: #94a3b8;">Select Gender</option>
                                        <option value="male" style="color: white;">Male</option>
                                        <option value="female" style="color: white;">Female</option>
                                        <option value="other" style="color: white;">Other</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label style="color: white; font-weight: 600; margin-bottom: 8px; display: block;">
                                        <i class="bi bi-speedometer2 me-2" style="color: #3b82f6;"></i>
                                        Severity Level
                                    </label>
                                    <input type="range" id="severity" min="1" max="10" value="5" class="severity-slider" style="width: 100%;">
                                    <div class="d-flex justify-content-between mt-2">
                                        <span style="color: #94a3b8; font-size: 0.85rem;">Mild</span>
                                        <span style="color: #94a3b8; font-size: 0.85rem;">Moderate</span>
                                        <span style="color: #94a3b8; font-size: 0.85rem;">Severe</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Analyze Button -->
                        <button type="submit" class="analyze-btn" id="analyzeBtn" style="width: 100%; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; border: none; padding: 20px 40px; border-radius: 16px; font-weight: 700; font-size: 1.1rem; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 8px 30px rgba(59,130,246,0.3); display: flex; align-items: center; justify-content: center; gap: 12px;">
                            <i class="bi bi-cpu" style="font-size: 1.3rem;"></i>
                            Analyze Symptoms with AI →
                        </button>
                    </form>
                    
                    <!-- Results Area (Hidden by default) -->
                    <div id="resultsArea" style="display: none; margin-top: 50px;">
                        <div class="results-header" style="text-align: center; margin-bottom: 40px;">
                            <div class="result-icon" style="width: 80px; height: 80px; background: linear-gradient(135deg, #10b981 0%, #059669 100%); border-radius: 20px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; box-shadow: 0 15px 35px rgba(16,185,129,0.4);">
                                <i class="bi bi-clipboard2-pulse" style="font-size: 2.5rem; color: white;"></i>
                            </div>
                            <h3 style="font-size: 1.8rem; font-weight: 700; color: white; margin-bottom: 12px;">AI Analysis Complete</h3>
                            <p style="color: #94a3b8; font-size: 1.1rem;">Based on your symptoms, here's our preliminary assessment</p>
                        </div>
                        
                        <!-- Primary Recommendation -->
                        <div class="result-card" style="background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.2); border-radius: 20px; padding: 30px; margin-bottom: 30px;">
                            <div class="d-flex align-items-start gap: 20px">
                                <div class="warning-icon" style="width: 50px; height: 50px; background: rgba(239,68,68,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                    <i class="bi bi-exclamation-triangle-fill" style="font-size: 1.5rem; color: #ef4444;"></i>
                                </div>
                                <div>
                                    <h4 style="color: #ef4444; font-weight: 600; margin-bottom: 12px;">Recommendation: Seek Medical Attention</h4>
                                    <p style="color: #f87171; line-height: 1.6; margin: 0;">Based on your symptoms, we recommend consulting a healthcare professional promptly. Your symptoms may require medical evaluation and treatment.</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Possible Conditions -->
                        <div class="conditions-section mb-4">
                            <h4 style="color: white; font-weight: 600; margin-bottom: 20px;">
                                <i class="bi bi-list-ul me-2" style="color: #3b82f6;"></i>
                                Possible Conditions
                            </h4>
                            <div class="conditions-list">
                                <div class="result-card" style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 20px; margin-bottom: 15px;">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h5 style="color: white; font-weight: 600; margin-bottom: 8px;">Migraine</h5>
                                            <p style="color: #94a3b8; margin: 0; font-size: 0.9rem;">Severe headache often accompanied by nausea</p>
                                        </div>
                                        <span style="background: rgba(239,68,68,0.2); color: #ef4444; padding: 6px 12px; border-radius: 20px; font-weight: 600; font-size: 0.85rem;">High Match</span>
                                    </div>
                                </div>
                                <div class="result-card" style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 20px; margin-bottom: 15px;">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h5 style="color: white; font-weight: 600; margin-bottom: 8px;">Tension Headache</h5>
                                            <p style="color: #94a3b8; margin: 0; font-size: 0.9rem;">Common headache type caused by muscle tension</p>
                                        </div>
                                        <span style="background: rgba(245,158,11,0.2); color: #f59e0b; padding: 6px 12px; border-radius: 20px; font-weight: 600; font-size: 0.85rem;">Medium Match</span>
                                    </div>
                                </div>
                                <div class="result-card" style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 20px;">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h5 style="color: white; font-weight: 600; margin-bottom: 8px;">Sinusitis</h5>
                                            <p style="color: #94a3b8; margin: 0; font-size: 0.9rem;">Inflammation of sinus cavities causing pressure</p>
                                        </div>
                                        <span style="background: rgba(59,130,246,0.2); color: #3b82f6; padding: 6px 12px; border-radius: 20px; font-weight: 600; font-size: 0.85rem;">Low Match</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Emergency Actions -->
                        <div class="emergency-actions" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 20px; padding: 30px;">
                            <h4 style="color: white; font-weight: 600; margin-bottom: 20px; text-align: center;">
                                <i class="bi bi-shield-check me-2" style="color: #ef4444;"></i>
                                Emergency Actions
                            </h4>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <a href="tel:1122" class="emergency-action d-block text-center" style="background: rgba(239,68,68,0.2); border: 1px solid rgba(239,68,68,0.3); border-radius: 16px; padding: 20px; text-decoration: none; color: #ef4444; font-weight: 600; transition: all 0.3s ease;">
                                        <i class="bi bi-telephone-fill" style="font-size: 2rem; margin-bottom: 8px; display: block;"></i>
                                        Call Emergency 1122
                                    </a>
                                </div>
                                <div class="col-md-6">
                                    <a href="contact.php" class="emergency-action d-block text-center" style="background: rgba(59,130,246,0.2); border: 1px solid rgba(59,130,246,0.3); border-radius: 16px; padding: 20px; text-decoration: none; color: #3b82f6; font-weight: 600; transition: all 0.3s ease;">
                                        <i class="bi bi-hospital" style="font-size: 2rem; margin-bottom: 8px; display: block;"></i>
                                        Find Hospital
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Reset Button -->
                        <div class="text-center mt-4">
                            <button type="button" onclick="resetForm()" style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); color: white; padding: 12px 30px; border-radius: 12px; font-weight: 600; cursor: pointer; transition: all 0.3s ease;">
                                <i class="bi bi-arrow-clockwise me-2"></i>
                                Start New Analysis
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- JavaScript for Symptom Checker -->
<script>
let selectedSymptoms = [];

// Toggle symptom selection
function toggleSymptom(element, symptom) {
    element.classList.toggle('selected');
    
    if (selectedSymptoms.includes(symptom)) {
        selectedSymptoms = selectedSymptoms.filter(s => s !== symptom);
    } else {
        selectedSymptoms.push(symptom);
    }
    
    // Update textarea with selected symptoms
    const textarea = document.getElementById('symptoms');
    const currentText = textarea.value;
    const symptomText = symptom.charAt(0).toUpperCase() + symptom.slice(1);
    
    if (selectedSymptoms.includes(symptom)) {
        if (currentText && !currentText.includes(symptomText)) {
            textarea.value = currentText + ', ' + symptomText;
        } else if (!currentText) {
            textarea.value = symptomText;
        }
    } else {
        textarea.value = currentText.replace(', ' + symptomText, '').replace(symptomText, '');
    }
}

// Analyze symptoms
function analyzeSymptoms() {
    const btn = document.getElementById('analyzeBtn');
    const results = document.getElementById('resultsArea');
    const symptoms = document.getElementById('symptoms').value;
    
    if (!symptoms.trim()) {
        showNotification('Please describe your symptoms first.', 'error');
        return;
    }
    
    // Show loading state
    btn.innerHTML = '<div class="loading-spinner" style="width: 20px; height: 20px; border: 2px solid rgba(255,255,255,0.3); border-top: 2px solid white; border-radius: 50%; margin-right: 10px;"></div> AI Analyzing...';
    btn.disabled = true;
    
    // Simulate AI analysis
    setTimeout(() => {
        btn.innerHTML = '<i class="bi bi-cpu" style="font-size: 1.3rem;"></i> Analyze Symptoms with AI →';
        btn.disabled = false;
        results.style.display = 'block';
        
        // Scroll to results
        results.scrollIntoView({ behavior: 'smooth', block: 'start' });
        
        showNotification('AI analysis complete! Please review the results.', 'success');
    }, 3000);
}

// Reset form
function resetForm() {
    document.getElementById('symptomCheckerForm').reset();
    document.getElementById('resultsArea').style.display = 'none';
    selectedSymptoms = [];
    
    // Clear selected symptom cards
    document.querySelectorAll('.symptom-card.selected').forEach(card => {
        card.classList.remove('selected');
    });
    
    // Scroll to top
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Show notification
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.style.cssText = `
        position: fixed;
        top: 2rem;
        right: 2rem;
        padding: 1rem 1.5rem;
        border-radius: 12px;
        color: white;
        font-weight: 600;
        z-index: 10000;
        animation: slideInRight 0.3s ease-out;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    `;
    
    if (type === 'success') {
        notification.style.background = 'linear-gradient(135deg, #10b981 0%, #059669 100%)';
    } else if (type === 'error') {
        notification.style.background = 'linear-gradient(135deg, #ef4444 0%, #dc2626 100%)';
    } else {
        notification.style.background = 'linear-gradient(135deg, #3b82f6 0%, #2563eb 100%)';
    }
    
    notification.textContent = message;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 3000);
}

// Add slide-in animation
const style = document.createElement('style');
style.textContent = `
    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(100px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
`;
document.head.appendChild(style);
</script>

<?php include 'includes/footer.php'; ?>
