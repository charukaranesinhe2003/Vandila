<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <?php include __DIR__ . '/../partials/favicon.php'; ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customize Tour - J Tours Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <style>
        /* Header & Stepper Wrapper Card */
        .header-stepper-card {
            background: white;
            border-radius: 12px;
            border: 1px solid var(--border-color);
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
            padding: 35px 40px;
        }
        .header-stepper-card::before {
            content: '';
            position: absolute;
            top: 0; right: 0; bottom: 0; left: 0;
            background: linear-gradient(to right, rgba(255,255,255,1) 0%, rgba(255,255,255,0.85) 45%, rgba(255,255,255,0.4) 100%), url('assets/images/dashboard-hero-new.webp') right center/cover no-repeat;
            z-index: 0;
        }

        /* Page Header Text */
        .page-header-card {
            position: relative;
            z-index: 2;
            max-width: 65%;
            margin-bottom: 45px;
        }
        .page-header-card .ph-text h2 {
            margin-top: 0;
            margin-bottom: 20px;
            color: #003B95;
            font-size: 2.2rem;
            font-weight: 700;
        }
        .page-header-card .ph-text p {
            margin: 0;
            color: #334155;
            font-size: 1.05rem;
            line-height: 1.7;
        }
        @media (max-width: 768px) {
            .header-stepper-card { padding: 25px; }
            .header-stepper-card::before { 
                background: linear-gradient(to bottom, rgba(255,255,255,1) 0%, rgba(255,255,255,0.9) 45%, rgba(255,255,255,0.7) 100%), url('assets/images/dashboard-hero-new.webp') center/cover no-repeat; 
            }
            .page-header-card { max-width: 100%; margin-bottom: 30px; }
        }

        /* Layout & Grid */
        .content-grid { display: grid; grid-template-columns: 1fr 350px; gap: 30px; align-items: start; }
        .form-column { min-width: 0; }
        .sidebar-column { position: sticky; top: 20px; }

        /* Stepper */
        .stepper-container { display: flex; justify-content: space-between; position: relative; padding: 15px 0 0 0; background: transparent; z-index: 2; }
        .stepper-line { position: absolute; top: 30px; left: 10%; right: 10%; height: 2px; background: #e2e8f0; z-index: 1; }
        .step { position: relative; z-index: 2; text-align: center; flex: 1; display: flex; flex-direction: column; align-items: center; }
        .step-circle { width: 30px; height: 30px; background: white; border: 2px solid #cbd5e1; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600; color: #64748b; margin-bottom: 12px; }
        .step.active .step-circle { border-color: #65a30d; background: #65a30d; color: white; }
        .step strong { font-size: 0.85rem; color: #334155; margin-bottom: 4px; font-weight: 600; transition: color 0.2s; }
        .step.active strong { color: #65a30d; }
        .step span { font-size: 0.75rem; color: #94a3b8; }

        /* Form Styles */
        .form-card { background: white; border-radius: 12px; border: 1px solid var(--border-color); overflow: hidden; }
        .form-header { display: flex; align-items: center; padding: 15px 25px; border-bottom: 1px solid var(--border-color); background: #f8fafc; }
        .form-header i { color: #003B95; margin-right: 12px; font-size: 1.2rem; }
        .form-header h3 { margin: 0; color: #003B95; font-size: 1.1rem; font-weight: 700; }
        .form-body { padding: 25px; }
        .form-row { display: flex; gap: 20px; margin-bottom: 20px; }
        .form-row > * { flex: 1; min-width: 0; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.85rem; color: #1e293b; }
        .form-group label span { color: #ef4444; }
        
        /* Inputs */
        .input-icon-wrapper { position: relative; }
        .input-icon-wrapper i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 0.9rem; }
        .input-icon-wrapper select, .input-icon-wrapper input { width: 100%; padding: 12px 15px 12px 40px; border: 1px solid var(--border-color); border-radius: 8px; font-family: 'Inter'; color: #334155; font-size: 0.9rem; outline: none; appearance: none; background: #fff; box-sizing: border-box; }
        .input-icon-wrapper select { background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E") no-repeat right 15px center; }
        .input-icon-wrapper select:focus, .input-icon-wrapper input:focus { border-color: #003B95; box-shadow: 0 0 0 2px rgba(0,59,149,0.1); }

        /* Checkbox Grid */
        .checkbox-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; }
        .check-box-item { display: flex; align-items: center; padding: 12px; border: 1px solid var(--border-color); border-radius: 8px; cursor: pointer; font-size: 0.85rem; font-weight: 500; color: #334155; transition: all 0.2s; background: white; }
        .check-box-item.active { border-color: #84cc16; background: #f7fee7; color: #4d7c0f; }
        .check-box-item input { display: none; }
        .custom-square-check { width: 18px; height: 18px; border: 1px solid #cbd5e1; border-radius: 4px; margin-right: 10px; display: flex; align-items: center; justify-content: center; background: white; flex-shrink: 0; }
        .check-box-item.active .custom-square-check { background: #65a30d; border-color: #65a30d; }
        .check-box-item.active .custom-square-check::after { content: '\f00c'; font-family: 'Font Awesome 5 Free'; font-weight: 900; color: white; font-size: 0.65rem; }

        /* Budget Slider */
        .budget-wrapper { padding: 5px 0; }
        .budget-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
        .budget-selected { text-align: right; }
        .budget-selected span { font-size: 0.75rem; color: #64748b; }
        .budget-selected strong { display: block; font-size: 1rem; font-weight: 700; color: #003B95; margin-top: 2px; }
        .range-slider-container { position: relative; height: 6px; background: #e2e8f0; border-radius: 3px; margin: 0 10px 10px 10px; }
        .slider-track { position: absolute; height: 100%; background: #003B95; left: 15%; right: 35%; border-radius: 3px; }
        .slider-thumb { position: absolute; top: 50%; transform: translate(-50%, -50%); width: 20px; height: 20px; background: white; border: 3px solid #003B95; border-radius: 50%; cursor: pointer; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }

        /* Upload & Trust Banner */
        .upload-box { border: 2px dashed #cbd5e1; border-radius: 8px; padding: 40px; text-align: center; background: white; cursor: pointer; transition: all 0.2s; }
        .upload-box:hover { border-color: #003B95; background: #f8fafc; }
        .upload-box i { font-size: 2rem; color: #94a3b8; margin-bottom: 15px; }
        .upload-box p { margin: 0 0 5px 0; font-weight: 500; color: #334155; }
        .upload-box span { font-size: 0.8rem; color: #94a3b8; }
        
        .form-trust-banner { background: #003B95; color: white; padding: 25px; display: flex; align-items: center; gap: 30px; position: relative; overflow: hidden; border-radius: 0 0 12px 12px; }
        .form-trust-banner::before { content: ''; position: absolute; top: 0; right: 0; bottom: 0; left: 0; background: url('assets/images/summary-train.webp') center/cover; opacity: 0.2; z-index: 1; }
        .form-trust-banner > * { position: relative; z-index: 2; }
        .ftb-main { text-align: center; border-right: 1px solid rgba(255,255,255,0.2); padding-right: 30px; }
        .ftb-main i { font-size: 2rem; margin-bottom: 10px; }
        .ftb-main h4 { margin: 0; font-size: 1rem; font-weight: 600; }
        .ftb-items { display: flex; gap: 30px; flex: 1; justify-content: space-around; }
        .ftb-item { display: flex; align-items: flex-start; gap: 12px; }
        .ftb-item i { font-size: 1.4rem; color: white; margin-top: 3px; }
        .ftb-item strong { display: block; font-size: 0.9rem; font-weight: 600; margin-bottom: 4px; }
        .ftb-item span { font-size: 0.8rem; color: rgba(255,255,255,0.8); line-height: 1.4; }

        /* Summary Column Styles */
        .summary-card { background: white; border-radius: 12px; border: 1px solid var(--border-color); overflow: hidden; margin-bottom: 20px; }
        .summary-header { padding: 20px; border-bottom: none; }
        .summary-header h4 { margin: 0; font-size: 1.1rem; color: #003B95; font-weight: 700; }
        
        .summary-image { padding: 0 20px; }
        .summary-img { width: 100%; height: 160px; object-fit: cover; border-radius: 8px; }
        
        .summary-details { padding: 20px; }
        .sd-item { display: flex; gap: 15px; margin-bottom: 18px; align-items: flex-start; }
        .sd-item:last-child { margin-bottom: 0; }
        .sd-item > i { color: #64748b; font-size: 1.1rem; width: 20px; text-align: center; margin-top: 2px; }
        .sd-content { flex: 1; }
        .sd-content strong { display: block; font-size: 0.8rem; color: #64748b; margin-bottom: 4px; font-weight: 500; }
        .sd-content span { font-size: 0.95rem; color: #1e293b; font-weight: 500; line-height: 1.4; }
        
        .pills { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 5px; }
        .pill { background: white; border: 1px solid #cbd5e1; padding: 4px 10px; border-radius: 6px; font-size: 0.75rem; color: #334155; font-weight: 500; }
        
        .est-budget { padding: 20px; border-top: 1px solid var(--border-color); text-align: center; }
        .est-budget span { font-size: 0.85rem; color: #64748b; display: block; margin-bottom: 5px; }
        .est-budget h3 { margin: 0 0 10px 0; color: #65a30d; font-size: 1.5rem; font-weight: 700; }
        .est-budget p { margin: 0; font-size: 0.75rem; color: #94a3b8; line-height: 1.4; }
        
        .quote-status { background: #fffbeb; border: 1px solid #fde68a; border-radius: 8px; padding: 15px; display: flex; gap: 15px; margin: 0 20px 20px 20px; }
        .quote-status > i { font-size: 1.5rem; color: #d97706; margin-top: 3px; }
        .qs-text strong { display: block; color: #b45309; font-size: 0.85rem; font-weight: 600; margin-bottom: 4px; }
        .qs-text h5 { margin: 0 0 5px 0; color: #1e293b; font-size: 0.95rem; font-weight: 700; }
        .qs-text p { margin: 0; font-size: 0.8rem; color: #64748b; line-height: 1.4; }
        
        .info-box { background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px; padding: 15px; display: flex; gap: 12px; margin: 0 20px 20px 20px; align-items: flex-start; }
        .info-box i { color: #3b82f6; font-size: 1.2rem; margin-top: 2px; }
        .info-box p { margin: 0; font-size: 0.85rem; color: #1e3a8a; line-height: 1.4; }
        
        .summary-actions { padding: 0 20px 20px 20px; display: flex; flex-direction: column; gap: 12px; }
        .summary-actions button { width: 100%; padding: 12px; border-radius: 8px; font-size: 0.95rem; font-weight: 600; cursor: pointer; display: flex; justify-content: center; align-items: center; gap: 8px; transition: all 0.2s; }
        .summary-actions .btn-outline { background: white; border: 1px solid #cbd5e1; color: #334155; }
        .summary-actions .btn-outline:hover { background: #f8fafc; border-color: #94a3b8; }
        .summary-actions .btn-green { background: #65a30d; border: none; color: white; }
        .summary-actions .btn-green:hover { background: #4d7c0f; }
        
        .how-it-works { padding: 25px; }
        .how-it-works h4 { margin: 0 0 20px 0; font-size: 1.1rem; color: #003B95; font-weight: 700; }
        .hiw-step { display: flex; gap: 15px; margin-bottom: 20px; }
        .hiw-step:last-child { margin-bottom: 0; }
        .hiw-icon { width: 36px; height: 36px; flex-shrink: 0; border-radius: 50%; display: flex; align-items: center; justify-content: center; position: relative; background: #f8fafc; border: 1px solid #e2e8f0; }
        .hiw-icon i { color: #64748b; font-size: 1rem; }
        .hiw-icon .hiw-num { position: absolute; bottom: -2px; right: -2px; width: 16px; height: 16px; background: #65a30d; color: white; font-size: 0.6rem; font-weight: bold; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid white; }
        .hiw-step.active .hiw-icon { background: #f0fdf4; border-color: #bbf7d0; }
        .hiw-step.active .hiw-icon i { color: #16a34a; }
        .hiw-text strong { display: block; font-size: 0.9rem; color: #1e293b; margin-bottom: 4px; font-weight: 600; }
        .hiw-text p { margin: 0; font-size: 0.8rem; color: #64748b; line-height: 1.4; }
        
        /* Promo Cards in Sidebar */
        .promo-card { border-radius: 12px; padding: 20px; text-align: left; margin-bottom: 15px; }
        .promo-card.green { background: white; border: 1px solid var(--border-color); box-shadow: 0 2px 4px rgba(0,0,0,0.02); }
        .promo-card.green h4 { color: #003B95; margin: 0 0 8px 0; font-size: 1rem; font-weight: 700; }
        .promo-card.green img { width: 100%; border-radius: 8px; margin-bottom: 15px; height: 120px; object-fit: cover; }
        .promo-card.green p { color: #64748b; font-size: 0.85rem; margin-bottom: 15px; line-height: 1.5; }
        
        .promo-card.blue { background: white; border: 1px solid var(--border-color); box-shadow: 0 2px 4px rgba(0,0,0,0.02); }
        .promo-card.blue h4 { color: #1e293b; margin: 0 0 8px 0; font-size: 1rem; font-weight: 700; }
        .promo-card.blue p { color: #64748b; font-size: 0.85rem; margin-bottom: 15px; line-height: 1.5; }
        
        .btn-green-sm { background: #65a30d; color: white; border: none; padding: 10px; border-radius: 8px; font-size: 0.9rem; font-weight: 600; cursor: pointer; width: 100%; transition: background 0.2s; }
        .btn-green-sm:hover { background: #4d7c0f; }
        .btn-outline-blue { background: white; color: #003B95; border: 1px solid #003B95; padding: 10px; border-radius: 8px; font-size: 0.9rem; font-weight: 600; cursor: pointer; width: 100%; transition: all 0.2s; }
        .btn-outline-blue:hover { background: #f8fafc; }

        @media (max-width: 1024px) {
            .content-grid { grid-template-columns: 1fr; }
            .form-trust-banner { flex-direction: column; gap: 20px; align-items: flex-start; }
            .ftb-main { border-right: none; border-bottom: 1px solid rgba(255,255,255,0.2); padding-right: 0; padding-bottom: 20px; width: 100%; text-align: left; }
            .ftb-items { flex-direction: column; width: 100%; gap: 15px; }
            .form-row { flex-direction: column; gap: 15px; margin-bottom: 15px; }
            .form-group[style*="display: flex"] { flex-direction: column; gap: 15px !important; }
            .checkbox-grid { grid-template-columns: repeat(2, 1fr); }
            .header-stepper-card { padding: 25px; }
        }
        @media (max-width: 600px) {
            .checkbox-grid { grid-template-columns: 1fr; }
            .stepper-line { display: none; }
            .stepper-container { flex-direction: column; gap: 15px; align-items: flex-start; }
            .step { flex-direction: row; gap: 15px; text-align: left; }
            .step-circle { margin-bottom: 0; }
        }
    </style>
</head>
<body>

<div class="dashboard-layout">
    
    <!-- Sidebar -->
    <?php include __DIR__ . '/../partials/client_sidebar.php'; ?>

    <!-- Main Area -->
    <div class="main-area">
        
        <?php 
        $pageTitle = 'Customize Tour';
        include __DIR__ . '/../partials/client_topbar.php'; 
        ?>
        
        <!-- Dashboard Content -->
        <main class="dashboard-content">
            <div class="content-grid">
                
                <!-- Left Column (Form) -->
                <div class="form-column">
                    
                    <?php if (isset($success) && $success): ?>
                        <div style="background: #dcfce7; color: #166534; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: 500;">
                            <i class="fas fa-check-circle" style="margin-right: 8px;"></i> <?php echo htmlspecialchars($success); ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (isset($error) && $error): ?>
                        <div style="background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: 500;">
                            <i class="fas fa-exclamation-circle" style="margin-right: 8px;"></i> <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>

                    <div class="header-stepper-card">
                        <div class="page-header-card">
                            <div class="ph-text">
                                <h2>Customize Your Tour</h2>
                                <p>Tell us your travel preferences and we'll craft the perfect journey for you.<br>Submit your request, receive a budget quote from our team, and confirm & reserve everything from your dashboard.</p>
                            </div>
                        </div>
                        
                        <div class="stepper-container">
                            <div class="stepper-line"></div>
                            <div class="step active">
                                <div class="step-circle">1</div>
                                <strong>Customize Request</strong>
                                <span>Fill your preferences</span>
                            </div>
                            <div class="step">
                                <div class="step-circle">2</div>
                                <strong>Submit to Admin</strong>
                                <span>We review your request</span>
                            </div>
                            <div class="step">
                                <div class="step-circle">3</div>
                                <strong>Receive Budget Quote</strong>
                                <span>Get your estimated budget</span>
                            </div>
                            <div class="step">
                                <div class="step-circle">4</div>
                                <strong>Confirm & Reserve</strong>
                                <span>Finalize & enjoy your tour</span>
                            </div>
                        </div>
                    </div>
                    
                    <div id="success-screen" style="display: none; text-align: center; padding: 50px 20px; background: white; border-radius: 12px; border: 1px solid var(--border-color); margin-top: 20px;">
                        <i class="fas fa-check-circle" style="font-size: 4rem; color: var(--accent-green); margin-bottom: 20px;"></i>
                        <h2 style="color: var(--text-dark); margin-bottom: 10px;">Request Submitted Successfully!</h2>
                        <p style="color: var(--text-gray); max-width: 500px; margin: 0 auto;">Our travel experts are reviewing your preferences. We will craft a customized itinerary and send you a budget quote shortly. You can track the status in your dashboard.</p>
                        <button class="btn-outline" style="margin-top: 30px;" onclick="window.location.reload();">Submit Another Request</button>
                    </div>
                    
                    <form id="customizeForm" enctype="multipart/form-data">
                        <div class="form-card">
                            <div class="form-header">
                                <i class="far fa-clipboard"></i>
                                <h3>Tour Preferences</h3>
                            </div>
                            
                            <div class="form-body">
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Destination / Country <span>*</span></label>
                                        <div class="input-icon-wrapper">
                                            <i class="far fa-star"></i>
                                            <input type="text" name="destination" id="f_dest" list="destList" required placeholder="Select or type destination">
                                            <datalist id="destList">
                                                <?php foreach ($formOptions['destinations'] ?? [] as $opt): ?>
                                                    <option value="<?= htmlspecialchars($opt) ?>"></option>
                                                <?php endforeach; ?>
                                            </datalist>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>City or Preferred Route <span>*</span></label>
                                        <div class="input-icon-wrapper">
                                            <i class="fas fa-map-marker-alt"></i>
                                            <input type="text" name="route" list="routeList" required placeholder="Select or type route">
                                            <datalist id="routeList">
                                                <?php foreach ($formOptions['routes'] ?? [] as $opt): ?>
                                                    <option value="<?= htmlspecialchars($opt) ?>"></option>
                                                <?php endforeach; ?>
                                            </datalist>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Tour Category <span>*</span></label>
                                        <div class="input-icon-wrapper">
                                            <i class="fas fa-users"></i>
                                            <input type="text" name="tour_category" list="categoryList" required placeholder="Select or type category">
                                            <datalist id="categoryList">
                                                <?php foreach ($formOptions['tour_categories'] ?? [] as $opt): ?>
                                                    <option value="<?= htmlspecialchars($opt) ?>"></option>
                                                <?php endforeach; ?>
                                            </datalist>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-row two-cols">
                                    <div class="form-group" style="display: flex; gap: 15px;">
                                        <div style="flex:1;">
                                            <label>Start Date <span>*</span></label>
                                            <div class="input-icon-wrapper">
                                                <i class="far fa-calendar-alt"></i>
                                                <input type="date" name="start_date" id="f_start" required>
                                            </div>
                                        </div>
                                        <div style="flex:1;">
                                            <label>End Date <span>*</span></label>
                                            <div class="input-icon-wrapper">
                                                <i class="far fa-calendar-alt"></i>
                                                <input type="date" name="end_date" id="f_end" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group" style="display: flex; gap: 15px;">
                                        <div style="flex:1;">
                                            <label>Duration <span>*</span></label>
                                            <div class="input-icon-wrapper">
                                                <i class="far fa-clock"></i>
                                                <input type="text" name="duration_days" id="f_dur" list="durationList" required placeholder="Select or type duration">
                                                <datalist id="durationList">
                                                    <?php foreach ($formOptions['durations'] ?? [] as $opt): ?>
                                                        <option value="<?= htmlspecialchars($opt) ?>"></option>
                                                    <?php endforeach; ?>
                                                </datalist>
                                            </div>
                                        </div>
                                        <div style="flex:1;">
                                            <label>Number of Travelers <span>*</span></label>
                                            <div style="display: flex; gap: 10px;">
                                                <div class="input-icon-wrapper" style="flex:1;">
                                                    <i class="far fa-user"></i>
                                                    <input type="text" name="adults" id="f_adults" list="adultsList" required placeholder="Adults">
                                                    <datalist id="adultsList">
                                                        <?php foreach ($formOptions['adults'] ?? [] as $opt): ?>
                                                            <option value="<?= htmlspecialchars($opt) ?>"></option>
                                                        <?php endforeach; ?>
                                                    </datalist>
                                                </div>
                                                <div class="input-icon-wrapper" style="flex:1;">
                                                    <i class="fas fa-child"></i>
                                                    <input type="text" name="children" id="f_child" list="childrenList" placeholder="Children">
                                                    <datalist id="childrenList">
                                                        <?php foreach ($formOptions['children'] ?? [] as $opt): ?>
                                                            <option value="<?= htmlspecialchars($opt) ?>"></option>
                                                        <?php endforeach; ?>
                                                    </datalist>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Hotel Category <span>*</span></label>
                                        <div class="input-icon-wrapper">
                                            <i class="far fa-building"></i>
                                            <input type="text" name="hotel_category" id="f_hotel" list="hotelList" required placeholder="Select or type hotel">
                                            <datalist id="hotelList">
                                                <?php foreach ($formOptions['hotel_categories'] ?? [] as $opt): ?>
                                                    <option value="<?= htmlspecialchars($opt) ?>"></option>
                                                <?php endforeach; ?>
                                            </datalist>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Room Type <span>*</span></label>
                                        <div class="input-icon-wrapper">
                                            <i class="fas fa-bed"></i>
                                            <input type="text" name="room_type" list="roomList" required placeholder="Select or type room">
                                            <datalist id="roomList">
                                                <?php foreach ($formOptions['room_types'] ?? [] as $opt): ?>
                                                    <option value="<?= htmlspecialchars($opt) ?>"></option>
                                                <?php endforeach; ?>
                                            </datalist>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Transport Preference <span>*</span></label>
                                        <div class="input-icon-wrapper">
                                            <i class="fas fa-car"></i>
                                            <input type="text" name="transport_preference" id="f_trans" list="transportList" required placeholder="Select or type transport">
                                            <datalist id="transportList">
                                                <?php foreach ($formOptions['transports'] ?? [] as $opt): ?>
                                                    <option value="<?= htmlspecialchars($opt) ?>"></option>
                                                <?php endforeach; ?>
                                            </datalist>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Meal Plan</label>
                                        <div class="input-icon-wrapper">
                                            <i class="fas fa-utensils"></i>
                                            <input type="text" name="meal_plan" id="f_meal" list="mealList" placeholder="Select or type meal plan">
                                            <datalist id="mealList">
                                                <?php foreach ($formOptions['meals'] ?? [] as $opt): ?>
                                                    <option value="<?= htmlspecialchars($opt) ?>"></option>
                                                <?php endforeach; ?>
                                            </datalist>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Preferred Language (Guide)</label>
                                        <div class="input-icon-wrapper">
                                            <i class="far fa-comment"></i>
                                            <input type="text" name="preferred_language" list="languageList" placeholder="Select or type language">
                                            <datalist id="languageList">
                                                <?php foreach ($formOptions['languages'] ?? [] as $opt): ?>
                                                    <option value="<?= htmlspecialchars($opt) ?>"></option>
                                                <?php endforeach; ?>
                                            </datalist>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Pickup Location</label>
                                        <div class="input-icon-wrapper">
                                            <i class="fas fa-map-pin"></i>
                                            <input type="text" name="pickup_location" list="pickupList" placeholder="Select or type pickup">
                                            <datalist id="pickupList">
                                                <?php foreach ($formOptions['pickups'] ?? [] as $opt): ?>
                                                    <option value="<?= htmlspecialchars($opt) ?>"></option>
                                                <?php endforeach; ?>
                                            </datalist>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label>Activities & Add-ons (Select all that interest you)</label>
                                    <div class="checkbox-grid">
                                        <label class="check-box-item active">
                                            <div class="custom-square-check"></div>
                                            <input type="checkbox" name="activities[]" value="Sightseeing" checked onchange="toggleCheck(this)"> Sightseeing
                                        </label>
                                        <label class="check-box-item">
                                            <div class="custom-square-check"></div>
                                            <input type="checkbox" name="activities[]" value="Trekking" onchange="toggleCheck(this)"> Trekking
                                        </label>
                                        <label class="check-box-item active">
                                            <div class="custom-square-check"></div>
                                            <input type="checkbox" name="activities[]" value="Cricket Tickets" checked onchange="toggleCheck(this)"> Cricket Tickets
                                        </label>
                                        <label class="check-box-item active">
                                            <div class="custom-square-check"></div>
                                            <input type="checkbox" name="activities[]" value="Airport Pickup" checked onchange="toggleCheck(this)"> Airport Pickup
                                        </label>
                                        <label class="check-box-item active">
                                            <div class="custom-square-check"></div>
                                            <input type="checkbox" name="activities[]" value="Guide / Escort" checked onchange="toggleCheck(this)"> Guide / Tour Escort
                                        </label>
                                        <label class="check-box-item">
                                            <div class="custom-square-check"></div>
                                            <input type="checkbox" name="activities[]" value="Photography" onchange="toggleCheck(this)"> Photography
                                        </label>
                                        <label class="check-box-item">
                                            <div class="custom-square-check"></div>
                                            <input type="checkbox" name="activities[]" value="Luxury Stay" onchange="toggleCheck(this)"> Luxury Stay
                                        </label>
                                        <label class="check-box-item">
                                            <div class="custom-square-check"></div>
                                            <input type="checkbox" name="activities[]" value="Adventure Sports" onchange="toggleCheck(this)"> Adventure Sports
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="form-group" style="padding-top: 20px; border-top: 1px solid var(--border-color); margin-top: 20px;">
                                    <div style="display: flex; justify-content: space-between; align-items: center; background: #f8fafc; padding: 20px; border-radius: 8px; border: 1px dashed #cbd5e1;">
                                        <div>
                                            <h4 style="margin: 0 0 5px 0; color: #003B95; font-size: 1.05rem;">Not sure where to start?</h4>
                                            <p style="margin: 0; font-size: 0.85rem; color: #64748b;">Browse our standard tour packages to get an idea of inclusions and pricing.</p>
                                        </div>
                                        <button type="button" class="btn-outline-blue" style="width: auto; padding: 10px 20px;" onclick="document.getElementById('packagesModal').style.display = 'flex';">
                                            <i class="far fa-eye"></i> View Standard Packages
                                        </button>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label>Special Requests / Additional Information</label>
                                    <textarea name="special_requests" rows="4" style="width: 100%; padding: 15px; border: 1px solid var(--border-color); border-radius: 8px; font-family: 'Inter'; resize: none; font-size: 0.9rem;" placeholder="We would like a scenic train ride in Nuwara Eliya and a cultural dance show in Kandy."></textarea>
                                    <div style="text-align: right; font-size: 0.75rem; color: var(--text-gray); margin-top: 5px;">90/500</div>
                                </div>
                                
                                <div class="form-group">
                                    <label>Upload Documents (Optional)</label>
                                    <p style="font-size: 0.8rem; color: var(--text-gray); margin: 0 0 10px 0;">You can upload passport copies, reference itineraries or any other documents.</p>
                                    <div class="upload-box" onclick="document.getElementById('file_upload').click()">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                        <p>Drag & drop files here or click to browse</p>
                                        <span>PDF, JPG, PNG up to 10MB each</span>
                                        <input type="file" name="document" id="file_upload" style="display: none;" accept=".pdf,.jpg,.jpeg,.png" onchange="updateFileName(this)">
                                        <div id="file_name_display" style="margin-top: 10px; color: var(--accent-green); font-weight: 600; font-size: 0.85rem;"></div>
                                    </div>
                                </div>
                                
                            </div>
                            
                            <!-- Trust Banner inside form -->
                            <div class="form-trust-banner">
                                <div class="ftb-main">
                                    <i class="fas fa-shield-alt"></i>
                                    <h4>Your journey is safe with J Tours</h4>
                                </div>
                                <div class="ftb-items">
                                    <div class="ftb-item">
                                        <i class="fas fa-lock"></i>
                                        <div>
                                            <strong>Secure & Trusted</strong>
                                            <span>Your data is protected<br>with top security.</span>
                                        </div>
                                    </div>
                                    <div class="ftb-item">
                                        <i class="fas fa-user-check"></i>
                                        <div>
                                            <strong>Expert Planning</strong>
                                            <span>Our experts craft the best<br>itinerary for you.</span>
                                        </div>
                                    </div>
                                    <div class="ftb-item">
                                        <i class="fas fa-certificate"></i>
                                        <div>
                                            <strong>Best Price Guarantee</strong>
                                            <span>We ensure the best value<br>for your money.</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                    </form>
                </div>
                
                <!-- Right Column (Summary Sidebar) -->
                <div class="sidebar-column">
                    <div class="summary-sidebar" style="position: sticky; top: 30px;">
                        
                        <div class="summary-card">
                            <div class="summary-header">
                                <h4>Your Custom Tour Summary</h4>
                            </div>
                            <img src="assets/images/summary-train.webp" alt="Train" class="summary-img">
                            
                            <div class="summary-details">
                                <div class="sd-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <div class="sd-content">
                                        <strong>Destination</strong>
                                        <span id="sum_dest">Sri Lanka</span>
                                    </div>
                                </div>
                                <div class="sd-item">
                                    <i class="far fa-calendar-alt"></i>
                                    <div class="sd-content">
                                        <strong>Travel Dates</strong>
                                        <span id="sum_dates">15 Aug 2025 - 22 Aug 2025</span>
                                    </div>
                                </div>
                                <div class="sd-item">
                                    <i class="far fa-clock"></i>
                                    <div class="sd-content">
                                        <strong>Duration</strong>
                                        <span id="sum_dur">8 Days / 7 Nights</span>
                                    </div>
                                </div>
                                <div class="sd-item">
                                    <i class="fas fa-users"></i>
                                    <div class="sd-content">
                                        <strong>Travelers</strong>
                                        <span id="sum_trav">2 Adults, 1 Child</span>
                                    </div>
                                </div>
                                <div class="sd-item">
                                    <i class="far fa-building"></i>
                                    <div class="sd-content">
                                        <strong>Hotel Preference</strong>
                                        <span id="sum_hotel">4 Star • Deluxe Room</span>
                                    </div>
                                </div>
                                <div class="sd-item">
                                    <i class="fas fa-car"></i>
                                    <div class="sd-content">
                                        <strong>Transport</strong>
                                        <span id="sum_trans">Private Vehicle</span>
                                    </div>
                                </div>
                                <div class="sd-item">
                                    <i class="fas fa-utensils"></i>
                                    <div class="sd-content">
                                        <strong>Meal Plan</strong>
                                        <span id="sum_meal">Breakfast & Dinner</span>
                                    </div>
                                </div>
                                <div class="sd-item">
                                    <i class="fas fa-star"></i>
                                    <div class="sd-content" style="width: 100%;">
                                        <strong>Activities & Add-ons</strong>
                                        <div class="pills" id="sum_acts">
                                            <div class="pill">Sightseeing</div>
                                            <div class="pill">Cricket Tickets</div>
                                            <div class="pill">Airport Pickup</div>
                                            <div class="pill">Guide / Escort</div>
                                            <div class="pill" style="background: white; border: none; font-size: 0.7rem; color: var(--text-gray);">+ 1 more</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="est-budget" style="margin-top: 15px; padding: 20px; border-top: 1px solid var(--border-color); text-align: center; background: #f8fafc; border-bottom: 1px solid var(--border-color);">
                                <span style="font-size: 0.85rem; color: #64748b; display: block; margin-bottom: 5px;">Real-time Estimated Cost</span>
                                <h3 id="sum_est_cost" style="margin: 0 0 10px 0; color: #65a30d; font-size: 1.5rem; font-weight: 700;">LKR 0</h3>
                                <p style="margin: 0; font-size: 0.75rem; color: #94a3b8; line-height: 1.4;">This is a rough estimate. Final quote will be provided by admin.</p>
                            </div>

                            <div class="quote-status">
                                <i class="far fa-clock"></i>
                                <div class="qs-text">
                                    <strong>Pending admin review</strong>
                                    <h5>No quote yet</h5>
                                    <p>We'll notify you once our team sends the budget quote.</p>
                                </div>
                            </div>
                            
                            <div class="info-box">
                                <i class="fas fa-info-circle"></i>
                                <p>After you submit this request, admin will review your preferences and send a budget quote to your dashboard.</p>
                            </div>
                            
                            <div class="summary-actions">
                                <button type="button" class="btn-outline"><i class="far fa-save"></i> Save Draft</button>
                                <button type="submit" form="customizeForm" class="btn-green"><i class="far fa-paper-plane"></i> Submit Custom Tour Request</button>
                            </div>
                        </div>
                        
                        <div class="summary-card how-it-works">
                            <h4>How this works</h4>
                            
                            <div class="hiw-step active">
                                <div class="hiw-icon"><i class="fas fa-pen"></i></div>
                                <div class="hiw-text">
                                    <strong>1. Customize the tour</strong>
                                    <p>Fill in your preferences and submit your request.</p>
                                </div>
                            </div>
                            <div class="hiw-step">
                                <div class="hiw-icon"><i class="fas fa-file-invoice-dollar"></i></div>
                                <div class="hiw-text">
                                    <strong>2. We prepare the budget</strong>
                                    <p>Our team will create a custom itinerary and budget for you.</p>
                                </div>
                            </div>
                            <div class="hiw-step">
                                <div class="hiw-icon"><i class="fas fa-search"></i></div>
                                <div class="hiw-text">
                                    <strong>3. You review the quote</strong>
                                    <p>Check the itinerary and budget in your dashboard.</p>
                                </div>
                            </div>
                            <div class="hiw-step">
                                <div class="hiw-icon"><i class="far fa-calendar-check"></i></div>
                                <div class="hiw-text">
                                    <strong>4. Confirm & reserve</strong>
                                    <p>Approve the quote and we'll handle the rest!</p>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
                
            </div>
            
            <footer style="margin-top: 40px; margin-left: -30px; margin-right: -30px; margin-bottom: -30px; padding: 20px 30px; background: #003B95; color: white; display: flex; justify-content: space-between; font-size: 0.85rem;">
                <div>© 2024 J Tours (Pvt) Ltd. All Rights Reserved. | Developed by <a href="https://chandila.site" target="_blank" style="color: inherit; text-decoration: none; font-weight: 600;">CHANDILA</a></div>
                <div>Crafting unforgettable journeys, just for you. <i class="fas fa-plane" style="color: #84cc16; margin-left: 5px;"></i></div>
            </footer>
        </main>
    </div>
</div>

<script>
// Checkbox toggle styling logic
function toggleCheck(checkbox) {
    if(checkbox.checked) {
        checkbox.parentElement.classList.add('active');
    } else {
        checkbox.parentElement.classList.remove('active');
    }
    updateSummary();
}

// File name display
function updateFileName(input) {
    if(input.files && input.files[0]) {
        document.getElementById('file_name_display').innerText = input.files[0].name;
    }
}

// Slider removed

// Live Summary Sidebar Updates
function updateSummary() {
    document.getElementById('sum_dest').innerText = document.getElementById('f_dest').value;
    
    const sDate = document.getElementById('f_start').value;
    const eDate = document.getElementById('f_end').value;
    if(sDate && eDate) {
        document.getElementById('sum_dates').innerText = `${sDate} to ${eDate}`;
    }
    
    const durSel = document.getElementById('f_dur');
    document.getElementById('sum_dur').innerText = durSel.value || 'Not specified';
    
    const adultSel = document.getElementById('f_adults');
    const childSel = document.getElementById('f_child');
    document.getElementById('sum_trav').innerText = `${adultSel.value || '0 Adults'}, ${childSel.value || '0 Children'}`;
    
    document.getElementById('sum_hotel').innerText = `${document.getElementById('f_hotel').value} • Deluxe Room`;
    document.getElementById('sum_trans').innerText = document.getElementById('f_trans').value;
    document.getElementById('sum_meal').innerText = document.getElementById('f_meal').value;
    
    // Update pills
    const checkboxes = document.querySelectorAll('input[name="activities[]"]:checked');
    const actsContainer = document.getElementById('sum_acts');
    actsContainer.innerHTML = '';
    
    let count = 0;
    checkboxes.forEach(cb => {
        if (count < 4) {
            actsContainer.innerHTML += `<div class="pill">${cb.value}</div>`;
        }
        count++;
    });
    if (count > 4) {
        actsContainer.innerHTML += `<div class="pill" style="background: white; border: none; font-size: 0.7rem; color: var(--text-gray);">+ ${count - 4} more</div>`;
    }
    
    // Real-time Estimated Cost Logic
    let estCost = 0;
    const adults = parseInt(adultSel.value) || 0;
    const children = parseInt(childSel.value) || 0;
    const days = parseInt(durSel.value) || 1;
    const hotel = document.getElementById('f_hotel').value || '';
    
    let basePerDay = 15000; // Base LKR per adult per day
    if(hotel.includes('5 Star')) basePerDay += 10000;
    if(hotel.includes('4 Star')) basePerDay += 5000;
    if(hotel.includes('Boutique')) basePerDay += 12000;
    
    estCost += (adults * basePerDay * days);
    estCost += (children * (basePerDay * 0.5) * days);
    estCost += (count * 2000 * (adults + children));
    
    const costElem = document.getElementById('sum_est_cost');
    if(costElem) {
        costElem.innerText = estCost > 0 ? 'LKR ' + estCost.toLocaleString('en-US') : 'Calculate...';
    }
}

// Listen to all form inputs
const inputs = document.querySelectorAll('#customizeForm input');
inputs.forEach(input => {
    input.addEventListener('change', updateSummary);
});

// Init dates if no existing data
if (!document.getElementById('f_start').value) {
    document.getElementById('f_start').value = '2025-08-15';
    document.getElementById('f_end').value = '2025-08-22';
}

<?php if (!empty($existingRequest)): ?>
    const data = <?= json_encode($existingRequest) ?>;
    
    // Hidden ID
    const form = document.getElementById('customizeForm');
    const inputId = document.createElement('input');
    inputId.type = 'hidden';
    inputId.name = 'request_id';
    inputId.value = data.id;
    form.appendChild(inputId);
    
    // Set standard inputs
    document.getElementById('f_dest').value = data.destination || '';
    document.querySelector('input[name="route"]').value = data.route || '';
    document.querySelector('input[name="tour_category"]').value = data.tour_category || '';
    document.getElementById('f_start').value = data.start_date || '';
    document.getElementById('f_end').value = data.end_date || '';
    document.getElementById('f_dur').value = data.duration_days || '';
    document.getElementById('f_adults').value = data.adults || '';
    document.getElementById('f_child').value = data.children || '';
    document.getElementById('f_hotel').value = data.hotel_category || '';
    document.querySelector('input[name="room_type"]').value = data.room_type || '';
    document.getElementById('f_trans').value = data.transport_preference || '';
    document.getElementById('f_meal').value = data.meal_plan || '';
    document.querySelector('input[name="preferred_language"]').value = data.preferred_language || '';
    document.querySelector('input[name="pickup_location"]').value = data.pickup_location || '';
    document.querySelector('textarea[name="special_requests"]').value = data.special_requests || '';
    
    // Set Budget (with null checks since slider might be removed)
    const minB = document.getElementById('minBudget');
    const maxB = document.getElementById('maxBudget');
    if (minB) minB.value = data.budget_min || 0;
    if (maxB) maxB.value = data.budget_max || 1000000;
    if (typeof updateSliderUI === 'function') updateSliderUI(); // Try to update slider if function exists
    // Fallback UI update
    const dispMin = document.getElementById('dispMin');
    const dispMax = document.getElementById('dispMax');
    if (dispMin) dispMin.innerText = parseInt(data.budget_min || 0).toLocaleString();
    if (dispMax) dispMax.innerText = parseInt(data.budget_max || 1000000).toLocaleString();
    
    // Set Activities Checkboxes
    if (data.activities) {
        let acts = [];
        try { acts = typeof data.activities === 'string' ? JSON.parse(data.activities) : data.activities; } catch(e){}
        const checkboxes = document.querySelectorAll('input[name="activities[]"]');
        checkboxes.forEach(cb => {
            if (acts.includes(cb.value)) {
                cb.checked = true;
                cb.closest('.check-box-item').classList.add('active');
            } else {
                cb.checked = false;
                cb.closest('.check-box-item').classList.remove('active');
            }
        });
    }
    
    // Change Button Text
    const submitBtn = document.querySelector('button[form="customizeForm"]');
    if (submitBtn) {
        submitBtn.innerHTML = 'Save Changes <i class="fas fa-arrow-right" style="margin-left: 10px;"></i>';
    }
    
    // Update Page Header
    const pageHeader = document.querySelector('.ph-text h2');
    if (pageHeader) pageHeader.innerText = 'Edit Tour Request';
<?php endif; ?>

updateSummary();

// AJAX Form Submission for SPA Logic
document.getElementById('customizeForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const submitBtn = document.querySelector('button[form="customizeForm"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';
    submitBtn.disabled = true;
    
    const formData = new FormData(this);
    
    fetch('customize-tour.php', {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Hide form and show success screen
            document.getElementById('customizeForm').style.display = 'none';
            document.getElementById('success-screen').style.display = 'block';
            
            // Hide the sidebar column so the user doesn't see a stuck submit button or leftover summary
            const sidebar = document.querySelector('.sidebar-column');
            if (sidebar) sidebar.style.display = 'none';
            
            // Update stepper to Step 2
            const steps = document.querySelectorAll('.stepper-container .step');
            if (steps && steps.length >= 2) {
                steps[0].classList.remove('active');
                steps[0].classList.add('completed');
                steps[1].classList.add('active');
            }
            
            // Scroll to top
            window.scrollTo({ top: 0, behavior: 'smooth' });
        } else {
            alert('Error: ' + data.error);
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An unexpected error occurred.');
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
});
</script>

<!-- Packages Modal -->
<div id="packagesModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.6); z-index: 1000; justify-content: center; align-items: center;">
    <div style="background: white; border-radius: 12px; width: 90%; max-width: 600px; max-height: 80vh; display: flex; flex-direction: column; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.2);">
        <div style="padding: 20px; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center; background: #f8fafc;">
            <h3 style="margin: 0; color: #003B95;"><i class="fas fa-cube"></i> Standard Packages</h3>
            <button onclick="document.getElementById('packagesModal').style.display='none'" style="background: none; border: none; font-size: 1.2rem; cursor: pointer; color: #64748b;"><i class="fas fa-times"></i></button>
        </div>
        <div style="padding: 20px; overflow-y: auto; flex: 1;">
            <?php if(empty($templates)): ?>
                <p style="text-align: center; color: #64748b; padding: 20px;">No standard packages available at the moment.</p>
            <?php else: ?>
                <?php foreach($templates as $tpl): ?>
                    <div style="border: 1px solid var(--border-color); border-radius: 8px; padding: 15px; margin-bottom: 15px; background: #f8fafc;">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px;">
                            <h4 style="margin: 0; color: #1e293b; font-size: 1.1rem;"><?= htmlspecialchars($tpl['name']) ?></h4>
                            <strong style="color: #65a30d; font-size: 1.1rem;">LKR <?= number_format($tpl['total_price'], 2) ?></strong>
                        </div>
                        <p style="margin: 0 0 15px 0; color: #64748b; font-size: 0.9rem;"><?= htmlspecialchars($tpl['description']) ?></p>
                        <button onclick="selectPackage('<?= htmlspecialchars(addslashes($tpl['description'])) ?>');" class="btn-outline-blue" style="width: auto; padding: 5px 15px; font-size: 0.85rem;">Use as base for my tour</button>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
<script>
function selectPackage(desc) {
    document.querySelector('textarea[name="special_requests"]').value += "Base Package: " + desc + "\n";
    document.getElementById('packagesModal').style.display = 'none';
}
</script>

</body>
</html>
