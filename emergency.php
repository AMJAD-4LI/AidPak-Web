<?php
$page_title = 'Emergency Response Dashboard - AidPak';
$page_description = 'Real-time emergency response dashboard with fast action UI for immediate medical assistance in Pakistan.';
include 'includes/header.php';
?>

<!-- Emergency Dashboard CSS -->
<style>
/* Emergency Dashboard Animations */
@keyframes emergency-pulse {
    0%, 100% { 
        transform: scale(1);
        box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7);
    }
    50% { 
        transform: scale(1.05);
        box-shadow: 0 0 20px 10px rgba(239, 68, 68, 0);
    }
}

@keyframes alert-flash {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

@keyframes countdown-timer {
    0% { transform: scale(1); }
    50% { transform: scale(1.1); }
    100% { transform: scale(1); }
}

@keyframes status-blink {
    0%, 100% { background-color: #ef4444; }
    50% { background-color: #dc2626; }
}

/* Dashboard Layout */
.dashboard-header {
    background: linear-gradient(135deg, #0a0e27 0%, #151932 100%);
    border-bottom: 2px solid rgba(239, 68, 68, 0.3);
    padding: 120px 0 20px;
}

.status-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: rgba(0, 0, 0, 0.3);
    border-radius: 12px;
    padding: 15px 20px;
    backdrop-filter: blur(10px);
}

.status-indicator {
    display: flex;
    align-items: center;
    gap: 10px;
}

.status-dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: #ef4444;
    animation: status-blink 2s infinite;
}

.emergency-timer {
    font-size: 1.5rem;
    font-weight: 700;
    color: #ef4444;
    font-family: 'Courier New', monospace;
}

/* Fast Action Buttons */
.emergency-action-btn {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    border: none;
    border-radius: 16px;
    padding: 20px 30px;
    color: white;
    font-weight: 700;
    font-size: 1.2rem;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 15px;
    min-height: 80px;
    position: relative;
    overflow: hidden;
    animation: emergency-pulse 2s infinite;
}

.emergency-action-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 40px rgba(239, 68, 68, 0.4);
    animation: none;
}

.emergency-action-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s;
}

.emergency-action-btn:hover::before {
    left: 100%;
}

/* Quick Dial Interface */
.quick-dial-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.dial-btn {
    background: rgba(255,255,255,0.05);
    border: 2px solid rgba(239, 68, 68, 0.3);
    border-radius: 20px;
    padding: 30px;
    height: 280px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    text-align: center;
    backdrop-filter: blur(20px);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.dial-btn:hover {
    border-color: rgba(239, 68, 68, 0.6);
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.3);
}

.dial-number {
    font-size: 2.5rem;
    font-weight: 800;
    color: #ef4444;
    margin-bottom: 10px;
    font-family: 'Courier New', monospace;
}

.dial-label {
    color: white;
    font-weight: 600;
    margin-bottom: 15px;
}

.dial-action {
    background: rgba(239, 68, 68, 0.2);
    border: 1px solid rgba(239, 68, 68, 0.4);
    border-radius: 12px;
    padding: 12px 20px;
    color: #f87171;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
}

.dial-action:hover {
    background: rgba(239, 68, 68, 0.3);
    color: white;
    transform: scale(1.05);
}

/* Emergency Protocols */
.protocol-card {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 20px;
    padding: 30px;
    backdrop-filter: blur(20px);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.protocol-card:hover {
    transform: translateY(-5px);
    border-color: rgba(239, 68, 68, 0.3);
    box-shadow: 0 20px 40px rgba(0,0,0,0.3);
}

.protocol-header {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
}

.protocol-icon {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 20px;
}

.protocol-title {
    color: white;
    font-size: 1.3rem;
    font-weight: 600;
}

.protocol-steps {
    list-style: none;
    padding: 0;
}

.protocol-step {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: 15px;
    color: #94a3b8;
    line-height: 1.6;
}

.step-number {
    width: 25px;
    height: 25px;
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 700;
    font-size: 12px;
    flex-shrink: 0;
    margin-top: 2px;
}

/* Emergency Checklist */
.checklist-container {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 20px;
    padding: 30px;
    backdrop-filter: blur(20px);
}

.checklist-item {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 15px;
    background: rgba(0,0,0,0.2);
    border-radius: 12px;
    margin-bottom: 12px;
    transition: all 0.3s ease;
}

.checklist-item:hover {
    background: rgba(239, 68, 68, 0.1);
}

.checklist-checkbox {
    width: 24px;
    height: 24px;
    border: 2px solid #ef4444;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.3s ease;
    flex-shrink: 0;
}

.checklist-checkbox:hover {
    background: rgba(239, 68, 68, 0.2);
}

.checklist-text {
    color: #94a3b8;
    font-weight: 500;
}

/* Location Sharing */
.location-card {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 20px;
    padding: 30px;
    backdrop-filter: blur(20px);
    text-align: center;
}

.location-btn {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    border: none;
    border-radius: 12px;
    padding: 15px 30px;
    color: white;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 10px;
}

.location-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 30px rgba(59, 130, 246, 0.4);
}

/* Severity Indicators */
.severity-critical {
    border-left: 4px solid #ef4444;
    background: rgba(239, 68, 68, 0.1);
}

.severity-high {
    border-left: 4px solid #f59e0b;
    background: rgba(245, 158, 11, 0.1);
}

.severity-medium {
    border-left: 4px solid #3b82f6;
    background: rgba(59, 130, 246, 0.1);
}

/* Responsive Design */
@media (max-width: 768px) {
    .status-bar {
        flex-direction: column;
        gap: 15px;
    }
    
    .emergency-action-btn {
        padding: 15px 20px;
        font-size: 1rem;
        min-height: 60px;
    }
    
    .quick-dial-grid {
        grid-template-columns: 1fr;
    }
    
    .dial-number {
        font-size: 2rem;
    }
    
    .dashboard-header {
        padding: 15px 0;
    }
}

@media (max-width: 576px) {
    .emergency-timer {
        font-size: 1.2rem;
    }
    
    .protocol-card,
    .checklist-container,
    .location-card {
        padding: 20px;
    }
    
    .dial-btn {
        padding: 20px;
    }
}
</style>

<!-- EMERGENCY DASHBOARD HEADER -->
<section class="dashboard-header">
    <div class="container-fluid">
        <div class="status-bar">
            <!-- Status Indicator -->
            <div class="status-indicator">
                <div class="status-dot"></div>
                <span style="color: #ef4444; font-weight: 600; font-size: 1.1rem;">EMERGENCY MODE ACTIVE</span>
            </div>
            
            <!-- Emergency Timer -->
            <div class="emergency-timer" id="emergencyTimer">
                00:00:00
            </div>
            
            <!-- Quick Actions -->
            <div style="display: flex; gap: 10px;">
                <button onclick="toggleSOS()" style="background: rgba(239, 68, 68, 0.2); border: 1px solid rgba(239, 68, 68, 0.4); border-radius: 8px; padding: 8px 16px; color: #f87171; font-weight: 600; cursor: pointer; transition: all 0.3s ease;">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>SOS
                </button>
                <button onclick="shareLocation()" style="background: rgba(59, 130, 246, 0.2); border: 1px solid rgba(59, 130, 246, 0.4); border-radius: 8px; padding: 8px 16px; color: #60a5fa; font-weight: 600; cursor: pointer; transition: all 0.3s ease;">
                    <i class="bi bi-geo-alt-fill me-2"></i>Share Location
                </button>
            </div>
        </div>
    </div>
</section>

<!-- FAST ACTION EMERGENCY BUTTONS -->
<section style="padding: 40px 0; background: linear-gradient(135deg, #151932 0%, #0a0e27 100%);">
    <div class="container-fluid">
        <div class="row g-4">
            <!-- Call 1122 -->
            <div class="col-md-6 col-lg-4">
                <a href="tel:1122" class="emergency-action-btn" style="width: 100%; min-width: 100%;">
                    <i class="bi bi-telephone-fill" style="font-size: 2rem;"></i>
                    <span>CALL 1122<br><small style="font-weight: 400; opacity: 0.8;">Emergency Rescue</small></span>
                </a>
            </div>
            
            <!-- Call Ambulance -->
            <div class="col-md-6 col-lg-4">
                <a href="tel:115" class="emergency-action-btn" style="width: 100%; min-width: 100%;">
                    <i class="bi bi-truck-front-fill" style="font-size: 2rem;"></i>
                    <span>CALL 115<br><small style="font-weight: 400; opacity: 0.8;">Ambulance Service</small></span>
                </a>
            </div>
            
            <!-- Call Fire -->
            <div class="col-md-6 col-lg-4">
                <a href="tel:16" class="emergency-action-btn" style="width: 100%; min-width: 100%;">
                    <i class="bi bi-fire" style="font-size: 2rem;"></i>
                    <span>CALL 16<br><small style="font-weight: 400; opacity: 0.8;">Fire Brigade</small></span>
                </a>
            </div>
            
            <!-- Call Police -->
            <div class="col-md-6 col-lg-4">
                <a href="tel:15" class="emergency-action-btn" style="width: 100%; min-width: 100%;">
                    <i class="bi bi-shield-fill" style="font-size: 2rem;"></i>
                    <span>CALL 15<br><small style="font-weight: 400; opacity: 0.8;">Police Emergency</small></span>
                </a>
            </div>
            
            <!-- Start CPR -->
            <div class="col-md-6 col-lg-4">
                <button onclick="startCPR()" class="emergency-action-btn" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); width: 100%; min-width: 100%;">
                    <i class="bi bi-heart-pulse-fill" style="font-size: 2rem;"></i>
                    <span>START CPR<br><small style="font-weight: 400; opacity: 0.8;">Cardiac Emergency</small></span>
                </button>
            </div>
            
            <!-- Emergency Guide -->
            <div class="col-md-6 col-lg-4">
                <a href="guides.php" class="emergency-action-btn" style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); width: 100%; min-width: 100%;">
                    <i class="bi bi-book-fill" style="font-size: 2rem;"></i>
                    <span>EMERGENCY GUIDE<br><small style="font-weight: 400; opacity: 0.8;">First Aid Instructions</small></span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- EMERGENCY PROTOCOLS SECTION -->
<section style="padding: 60px 0; background: linear-gradient(135deg, #0a0e27 0%, #151932 100%);">
    <div class="container-fluid">
        <div class="row g-4">
            <!-- CPR Protocol -->
            <div class="col-lg-6">
                <div class="protocol-card severity-critical">
                    <div class="protocol-header">
                        <div class="protocol-icon">
                            <i class="bi bi-heart-pulse-fill"></i>
                        </div>
                        <h3 class="protocol-title">CPR Protocol</h3>
                    </div>
                    <ul class="protocol-steps">
                        <li class="protocol-step">
                            <div class="step-number">1</div>
                            <span>Check responsiveness and breathing</span>
                        </li>
                        <li class="protocol-step">
                            <div class="step-number">2</div>
                            <span>Call 1122 and get AED if available</span>
                        </li>
                        <li class="protocol-step">
                            <div class="step-number">3</div>
                            <span>30 compressions at 100-120/min</span>
                        </li>
                        <li class="protocol-step">
                            <div class="step-number">4</div>
                            <span>2 rescue breaths, repeat cycle</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <!-- Choking Protocol -->
            <div class="col-lg-6">
                <div class="protocol-card severity-high">
                    <div class="protocol-header">
                        <div class="protocol-icon" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
                            <i class="bi bi-lungs-fill"></i>
                        </div>
                        <h3 class="protocol-title">Choking Protocol</h3>
                    </div>
                    <ul class="protocol-steps">
                        <li class="protocol-step">
                            <div class="step-number">1</div>
                            <span>Ask "Are you choking?"</span>
                        </li>
                        <li class="protocol-step">
                            <div class="step-number">2</div>
                            <span>5 back blows between shoulder blades</span>
                        </li>
                        <li class="protocol-step">
                            <div class="step-number">3</div>
                            <span>5 abdominal thrusts (Heimlich)</span>
                        </li>
                        <li class="protocol-step">
                            <div class="step-number">4</div>
                            <span>Continue until object expelled</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <!-- Bleeding Protocol -->
            <div class="col-lg-6">
                <div class="protocol-card severity-high">
                    <div class="protocol-header">
                        <div class="protocol-icon" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
                            <i class="bi bi-droplet-fill"></i>
                        </div>
                        <h3 class="protocol-title">Severe Bleeding</h3>
                    </div>
                    <ul class="protocol-steps">
                        <li class="protocol-step">
                            <div class="step-number">1</div>
                            <span>Apply direct pressure with clean cloth</span>
                        </li>
                        <li class="protocol-step">
                            <div class="step-number">2</div>
                            <span>Elevate injured area above heart</span>
                        </li>
                        <li class="protocol-step">
                            <div class="step-number">3</div>
                            <span>Apply pressure bandage if available</span>
                        </li>
                        <li class="protocol-step">
                            <div class="step-number">4</div>
                            <span>Call 1122 immediately</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <!-- Burn Protocol -->
            <div class="col-lg-6">
                <div class="protocol-card severity-medium">
                    <div class="protocol-header">
                        <div class="protocol-icon" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);">
                            <i class="bi bi-fire"></i>
                        </div>
                        <h3 class="protocol-title">Burn Treatment</h3>
                    </div>
                    <ul class="protocol-steps">
                        <li class="protocol-step">
                            <div class="step-number">1</div>
                            <span>Cool with running water 10-20 min</span>
                        </li>
                        <li class="protocol-step">
                            <div class="step-number">2</div>
                            <span>Remove clothing around burn area</span>
                        </li>
                        <li class="protocol-step">
                            <div class="step-number">3</div>
                            <span>Cover with sterile, non-stick dressing</span>
                        </li>
                        <li class="protocol-step">
                            <div class="step-number">4</div>
                            <span>Seek medical help for severe burns</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- EMERGENCY CHECKLIST SECTION -->
<section style="padding: 60px 0; background: linear-gradient(135deg, #151932 0%, #0a0e27 100%);">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="checklist-container">
                    <h3 style="color: white; font-size: 1.5rem; font-weight: 600; margin-bottom: 25px; text-align: center;">
                        <i class="bi bi-clipboard-check-fill me-2" style="color: #ef4444;"></i>
                        Emergency Response Checklist
                    </h3>
                    
                    <div class="checklist-item">
                        <div class="checklist-checkbox" onclick="toggleCheck(this)"></div>
                        <span class="checklist-text">Assess the scene for safety before approaching</span>
                    </div>
                    
                    <div class="checklist-item">
                        <div class="checklist-checkbox" onclick="toggleCheck(this)"></div>
                        <span class="checklist-text">Check victim's responsiveness and breathing</span>
                    </div>
                    
                    <div class="checklist-item">
                        <div class="checklist-checkbox" onclick="toggleCheck(this)"></div>
                        <span class="checklist-text">Call emergency services (1122) immediately</span>
                    </div>
                    
                    <div class="checklist-item">
                        <div class="checklist-checkbox" onclick="toggleCheck(this)"></div>
                        <span class="checklist-text">Provide appropriate first aid based on condition</span>
                    </div>
                    
                    <div class="checklist-item">
                        <div class="checklist-checkbox" onclick="toggleCheck(this)"></div>
                        <span class="checklist-text">Monitor vital signs until help arrives</span>
                    </div>
                    
                    <div class="checklist-item">
                        <div class="checklist-checkbox" onclick="toggleCheck(this)"></div>
                        <span class="checklist-text">Prepare information for emergency responders</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- LOCATION SHARING SECTION -->
<section style="padding: 60px 0; background: linear-gradient(135deg, #0a0e27 0%, #151932 100%);">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-6 mx-auto">
                <div class="location-card">
                    <div class="location-icon" style="width: 60px; height: 60px; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                        <i class="bi bi-geo-alt-fill" style="font-size: 24px; color: white;"></i>
                    </div>
                    <h3 style="color: white; font-size: 1.3rem; font-weight: 600; margin-bottom: 15px;">Share Your Location</h3>
                    <p style="color: #94a3b8; margin-bottom: 25px;">
                        Let emergency services know exactly where you are. Your current location will be shared with responders.
                    </p>
                    <button onclick="shareLocation()" class="location-btn">
                        <i class="bi bi-share-fill"></i>
                        Share Location Now
                    </button>
                    <div id="locationStatus" style="margin-top: 15px; color: #60a5fa; font-weight: 500;"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- EMERGENCY RESOURCES SECTION -->
<section style="padding: 60px 0; background: linear-gradient(135deg, #151932 0%, #0a0e27 100%);">
    <div class="container-fluid">
        <div class="text-center mb-5">
            <h3 style="color: white; font-size: 2rem; font-weight: 700; margin-bottom: 16px;">Emergency Resources</h3>
            <p style="color: #94a3b8; font-size: 1.1rem; max-width: 600px; margin: 0 auto;">Quick access to essential emergency information and guides</p>
        </div>
        
        <div class="row g-4">
            <!-- First Aid Guide -->
            <div class="col-md-6 col-lg-3">
                <div class="dial-btn">
                    <div class="resource-icon" style="width: 60px; height: 60px; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                        <i class="bi bi-book-fill" style="font-size: 24px; color: white;"></i>
                    </div>
                    <h4 style="color: white; font-weight: 600; margin-bottom: 10px;">First Aid Guide</h4>
                    <p style="color: #94a3b8; font-size: 0.9rem; margin-bottom: 20px;">Complete emergency medical procedures</p>
                    <a href="guides.php" class="dial-action">
                        <i class="bi bi-arrow-right"></i>View Guide
                    </a>
                </div>
            </div>
            
            <!-- Hospital Finder -->
            <div class="col-md-6 col-lg-3">
                <div class="dial-btn">
                    <div class="resource-icon" style="width: 60px; height: 60px; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                        <i class="bi bi-hospital" style="font-size: 24px; color: white;"></i>
                    </div>
                    <h4 style="color: white; font-weight: 600; margin-bottom: 10px;">Nearby Hospitals</h4>
                    <p style="color: #94a3b8; font-size: 0.9rem; margin-bottom: 20px;">Find closest medical facilities</p>
                    <button onclick="findHospitals()" class="dial-action" style="background: rgba(59, 130, 246, 0.2); border: 1px solid rgba(59, 130, 246, 0.4); color: #60a5fa;">
                        <i class="bi bi-search"></i>Find Now
                    </button>
                </div>
            </div>
            
            <!-- Emergency Contacts -->
            <div class="col-md-6 col-lg-3">
                <div class="dial-btn">
                    <div class="resource-icon" style="width: 60px; height: 60px; background: linear-gradient(135deg, #10b981 0%, #059669 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                        <i class="bi bi-telephone-fill" style="font-size: 24px; color: white;"></i>
                    </div>
                    <h4 style="color: white; font-weight: 600; margin-bottom: 10px;">Emergency Contacts</h4>
                    <p style="color: #94a3b8; font-size: 0.9rem; margin-bottom: 20px;">Save important emergency numbers</p>
                    <button onclick="saveContacts()" class="dial-action" style="background: rgba(16, 185, 129, 0.2); border: 1px solid rgba(16, 185, 129, 0.4); color: #34d399;">
                        <i class="bi bi-download"></i>Save Contacts
                    </button>
                </div>
            </div>
            
            <!-- Emergency Kit -->
            <div class="col-md-6 col-lg-3">
                <div class="dial-btn">
                    <div class="resource-icon" style="width: 60px; height: 60px; background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                        <i class="bi bi-box-seam" style="font-size: 24px; color: white;"></i>
                    </div>
                    <h4 style="color: white; font-weight: 600; margin-bottom: 10px;">Emergency Kit</h4>
                    <p style="color: #94a3b8; font-size: 0.9rem; margin-bottom: 20px;">Essential supplies checklist</p>
                    <a href="guides.php?search=emergency-kit" class="dial-action" style="background: rgba(139, 92, 246, 0.2); border: 1px solid rgba(139, 92, 246, 0.4); color: #a78bfa;">
                        <i class="bi bi-list-check"></i>View List
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Emergency Dashboard JavaScript -->
<script>
// Emergency Timer
let emergencyTimer = 0;
let timerInterval;

function startEmergencyTimer() {
    timerInterval = setInterval(() => {
        emergencyTimer++;
        const hours = Math.floor(emergencyTimer / 3600);
        const minutes = Math.floor((emergencyTimer % 3600) / 60);
        const seconds = emergencyTimer % 60;
        
        const display = 
            String(hours).padStart(2, '0') + ':' +
            String(minutes).padStart(2, '0') + ':' +
            String(seconds).padStart(2, '0');
            
        document.getElementById('emergencyTimer').textContent = display;
    }, 1000);
}

// Start timer on page load
startEmergencyTimer();

// SOS Function
function toggleSOS() {
    if (confirm('EMERGENCY SOS ACTIVATED!\n\nThis will call 1122 and share your location.\n\nContinue?')) {
        window.location.href = 'tel:1122';
        shareLocation();
        
        // Flash screen for emergency
        document.body.style.animation = 'alert-flash 0.5s 3';
        setTimeout(() => {
            document.body.style.animation = '';
        }, 1500);
    }
}

// CPR Function
function startCPR() {
    alert('CPR MODE ACTIVATED\n\n1. Call 1122 immediately\n2. Start chest compressions\n3. 30 compressions : 2 breaths\n4. Continue until help arrives\n\nTimer started for compression rate.');
    
    // Start CPR timer
    let cprTime = 0;
    const cprInterval = setInterval(() => {
        cprTime++;
        if (cprTime % 30 === 0) {
            alert('Time for breaths! 2 rescue breaths now.');
        }
    }, 1000);
    
    // Clear after 2 minutes
    setTimeout(() => clearInterval(cprInterval), 120000);
}

// Location Sharing
function shareLocation() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            (position) => {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                const locationStatus = document.getElementById('locationStatus');
                
                locationStatus.innerHTML = `
                    <i class="bi bi-check-circle-fill me-2"></i>
                    Location shared: ${lat.toFixed(4)}, ${lng.toFixed(4)}
                `;
                
                // Send to emergency services (simulation)
                console.log('Emergency location sent:', { lat, lng });
            },
            (error) => {
                document.getElementById('locationStatus').innerHTML = `
                    <i class="bi bi-x-circle-fill me-2"></i>
                    Location access denied
                `;
            }
        );
    } else {
        document.getElementById('locationStatus').innerHTML = `
            <i class="bi bi-x-circle-fill me-2"></i>
            Geolocation not supported
        `;
    }
}

// Checklist Toggle
function toggleCheck(checkbox) {
    if (checkbox.style.backgroundColor === 'rgb(239, 68, 68)') {
        checkbox.style.backgroundColor = '';
        checkbox.innerHTML = '';
    } else {
        checkbox.style.backgroundColor = '#ef4444';
        checkbox.innerHTML = '<i class="bi bi-check-fill" style="color: white; font-size: 14px; display: flex; align-items: center; justify-content: center; height: 100%;"></i>';
    }
}

// Find Hospitals
function findHospitals() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            (position) => {
                alert('Finding nearest hospitals...\n\nThis would open a map showing nearby hospitals based on your location.');
                // In a real app, this would integrate with Google Maps API
            },
            (error) => {
                alert('Location access required to find nearby hospitals.');
            }
        );
    } else {
        alert('Geolocation not supported on this device.');
    }
}

// Save Emergency Contacts (Dynamic from Database)
function saveContacts() {
    window.location.href = 'download_vcf.php';
}

// Keyboard shortcuts for emergency
document.addEventListener('keydown', (e) => {
    // Ctrl/Cmd + E for emergency call
    if ((e.ctrlKey || e.metaKey) && e.key === 'e') {
        e.preventDefault();
        window.location.href = 'tel:1122';
    }
    
    // Ctrl/Cmd + S for SOS
    if ((e.ctrlKey || e.metaKey) && e.key === 's') {
        e.preventDefault();
        toggleSOS();
    }
    
    // Space for CPR
    if (e.key === ' ' && e.target.tagName !== 'INPUT' && e.target.tagName !== 'TEXTAREA') {
        e.preventDefault();
        startCPR();
    }
});

// Prevent accidental back navigation during emergency
window.addEventListener('beforeunload', (e) => {
    if (emergencyTimer > 10) {
        e.preventDefault();
        e.returnValue = 'Emergency mode is active. Are you sure you want to leave?';
    }
});
</script>

<?php include 'includes/footer.php'; ?>
