<style>
.premium-export-header {
    background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
    padding: 2.5rem;
    border-radius: 15px;
    margin-bottom: 2rem;
    box-shadow: 0 10px 40px rgba(37, 99, 235, 0.3);
    position: relative;
    overflow: hidden;
}

.premium-export-header::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -20%;
    width: 300px;
    height: 300px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
}

.premium-export-header h1 {
    color: white;
    font-size: 2.5rem;
    font-weight: 700;
    margin: 0;
    position: relative;
    z-index: 1;
}

.premium-export-header p {
    color: rgba(255, 255, 255, 0.9);
    font-size: 1.1rem;
    margin: 0.5rem 0 0 0;
    position: relative;
    z-index: 1;
}

.export-card {
    border: none;
    border-radius: 20px;
    overflow: hidden;
    transition: all 0.3s ease;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
    height: 100%;
}

.export-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
}

.export-card-header {
    background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
    padding: 1.8rem 1.5rem;
    border: none;
    position: relative;
    overflow: hidden;
}

.export-card-header.fpv {
    background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
}

.export-card-header::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -10%;
    width: 150px;
    height: 150px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
}

.export-card-header h3 {
    color: white;
    font-size: 1.4rem;
    font-weight: 700;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.8rem;
    position: relative;
    z-index: 1;
}

.export-card-header i {
    font-size: 1.8rem;
}

.export-card-body {
    padding: 2rem 1.5rem;
    background: white;
}

.export-description {
    color: #64748b;
    font-size: 0.95rem;
    line-height: 1.6;
    margin-bottom: 1.5rem;
}

.filter-section {
    background: #f8fafc;
    padding: 1.5rem;
    border-radius: 12px;
    margin-bottom: 1.5rem;
}

.filter-section label {
    font-weight: 600;
    color: #334155;
    margin-bottom: 0.5rem;
    display: block;
    font-size: 0.9rem;
}

.filter-section input {
    border: 2px solid #e2e8f0;
    border-radius: 10px;
    padding: 0.75rem 1rem;
    transition: all 0.3s ease;
}

.filter-section input:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

.filter-section small {
    color: #94a3b8;
    font-size: 0.85rem;
}

.btn-export {
    padding: 1rem 1.5rem;
    font-size: 1rem;
    font-weight: 600;
    border-radius: 12px;
    border: none;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.8rem;
    margin-bottom: 0.8rem;
}

.btn-export i {
    font-size: 1.4rem;
}

.btn-export-pdf {
    background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);
    color: white;
}

.btn-export-pdf:hover {
    background: linear-gradient(135deg, #991b1b 0%, #7f1d1d 100%);
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(220, 38, 38, 0.4);
}

.btn-export-excel {
    background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
    color: white;
}

.btn-export-excel:hover {
    background: linear-gradient(135deg, #15803d 0%, #166534 100%);
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(22, 163, 74, 0.4);
}

.export-card-footer {
    background: #f8fafc;
    border: none;
    padding: 1.2rem 1.5rem;
    color: #64748b;
    font-size: 0.85rem;
}

.export-card-footer i {
    color: #2563eb;
}

.instruction-card {
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    border: none;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
}

.instruction-header {
    background: white;
    padding: 1.5rem;
    border-bottom: 2px solid #e2e8f0;
}

.instruction-header h5 {
    color: #1e293b;
    font-weight: 700;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.instruction-step {
    text-align: center;
    padding: 2rem 1.5rem;
    position: relative;
}

.instruction-step::after {
    content: '→';
    position: absolute;
    right: -1rem;
    top: 50%;
    transform: translateY(-50%);
    font-size: 2rem;
    color: #cbd5e1;
    font-weight: bold;
}

.instruction-step:last-child::after {
    display: none;
}

.instruction-icon {
    width: 80px;
    height: 80px;
    margin: 0 auto 1rem;
    background: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
}

.instruction-step:hover .instruction-icon {
    transform: scale(1.1) rotate(5deg);
}

.instruction-icon.primary {
    color: #2563eb;
    background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
}

.instruction-icon.success {
    color: #16a34a;
    background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
}

.instruction-icon.info {
    color: #0ea5e9;
    background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
}

.instruction-step h6 {
    color: #1e293b;
    font-weight: 700;
    font-size: 1.1rem;
    margin: 1rem 0 0.5rem 0;
}

.instruction-step p {
    color: #64748b;
    font-size: 0.9rem;
    margin: 0;
}
</style>

<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        <div class="container-fluid" style="padding-top: 1.5rem;">
            <!-- Premium Page Header -->
            <div class="premium-export-header">
                <h1><i class="fas fa-file-export"></i> Export Reports</h1>
                <p>Generate professional PDF and Excel reports for your business data</p>
            </div>

            <!-- Flash Message -->
            <?php echo get_message(); ?>

            <!-- Export Options -->
            <div class="row">
                <!-- Craddle V2 Report -->
                <div class="col-lg-6 mb-4">
                    <div class="export-card">
                        <div class="export-card-header">
                            <h3>
                                <i class="fas fa-chart-line"></i>
                                <span>Craddle V2 Transactions</span>
                            </h3>
                        </div>
                        <div class="export-card-body">
                            <p class="export-description">
                                Export comprehensive transaction reports including customer data, pressure readings, SM3 calculations, and financial summaries.
                            </p>
                            
                            <form id="craddleV2Form">
                                <div class="filter-section">
                                    <label>
                                        <i class="fas fa-filter"></i> Filter by Month
                                    </label>
                                    <input type="month" name="month" class="form-control">
                                    <small>Leave empty to export all records</small>
                                </div>
                                
                                <div class="d-grid">
                                    <button type="button" class="btn btn-export btn-export-pdf" onclick="exportReport('craddle-v2-pdf')">
                                        <i class="fas fa-file-pdf"></i>
                                        <span>Export to PDF</span>
                                    </button>
                                    <button type="button" class="btn btn-export btn-export-excel" onclick="exportReport('craddle-v2-excel')">
                                        <i class="fas fa-file-excel"></i>
                                        <span>Export to Excel</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                        <div class="export-card-footer">
                            <i class="fas fa-check-circle"></i>
                            Includes: Customer, Unit, Time, Pressure, SM3, Total Amount
                        </div>
                    </div>
                </div>

                <!-- FPV Calculator Report -->
                <div class="col-lg-6 mb-4">
                    <div class="export-card">
                        <div class="export-card-header fpv">
                            <h3>
                                <i class="fas fa-calculator"></i>
                                <span>FPV Calculator History</span>
                            </h3>
                        </div>
                        <div class="export-card-body">
                            <p class="export-description">
                                Export detailed calculator history with temperature, pressure, volume, gas properties, and SM3 calculation results.
                            </p>
                            
                            <form id="fpvForm">
                                <div class="filter-section">
                                    <label>
                                        <i class="fas fa-filter"></i> Filter by Month
                                    </label>
                                    <input type="month" name="month" class="form-control">
                                    <small>Leave empty to export all records</small>
                                </div>
                                
                                <div class="d-grid">
                                    <button type="button" class="btn btn-export btn-export-pdf" onclick="exportReport('fpv-pdf')">
                                        <i class="fas fa-file-pdf"></i>
                                        <span>Export to PDF</span>
                                    </button>
                                    <button type="button" class="btn btn-export btn-export-excel" onclick="exportReport('fpv-excel')">
                                        <i class="fas fa-file-excel"></i>
                                        <span>Export to Excel</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                        <div class="export-card-footer">
                            <i class="fas fa-check-circle"></i>
                            Includes: Temperature, Pressure, Volume, SG, CO2, N2, SM3
                        </div>
                    </div>
                </div>
            </div>

            <!-- Instructions -->
            <div class="row">
                <div class="col-12 mb-4">
                    <div class="instruction-card">
                        <div class="instruction-header">
                            <h5>
                                <i class="fas fa-lightbulb"></i>
                                How to Export Your Data
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="instruction-step">
                                        <div class="instruction-icon primary">
                                            <i class="fas fa-filter"></i>
                                        </div>
                                        <h6>Step 1: Filter</h6>
                                        <p>Select a specific month or leave empty for all data</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="instruction-step">
                                        <div class="instruction-icon success">
                                            <i class="fas fa-file-download"></i>
                                        </div>
                                        <h6>Step 2: Choose Format</h6>
                                        <p>PDF for printing or Excel for analysis</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="instruction-step">
                                        <div class="instruction-icon info">
                                            <i class="fas fa-check-double"></i>
                                        </div>
                                        <h6>Step 3: Done!</h6>
                                        <p>Your file will download automatically</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function exportReport(type) {
        let url = '<?php echo base_url(); ?>';
        let month = '';
        
        if (type === 'craddle-v2-pdf' || type === 'craddle-v2-excel') {
            month = document.querySelector('#craddleV2Form input[name="month"]').value;
            url += 'report/' + (type === 'craddle-v2-pdf' ? 'craddle_v2_pdf' : 'craddle_v2_excel');
        } else if (type === 'fpv-pdf' || type === 'fpv-excel') {
            month = document.querySelector('#fpvForm input[name="month"]').value;
            url += 'report/' + (type === 'fpv-pdf' ? 'fpv_pdf' : 'fpv_excel');
        }
        
        if (month) {
            // Convert YYYY-MM to date for filter
            url += '?month=' + month + '-01';
        }
        
        // Open in new tab
        window.open(url, '_blank');
        
        // Show success message
        Swal.fire({
            icon: 'success',
            title: 'Export Started',
            text: 'Your report is being generated. Check your downloads folder.',
            timer: 3000,
            timerProgressBar: true
        });
    }
</script>
