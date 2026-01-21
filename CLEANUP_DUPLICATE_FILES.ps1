# ========================================
# CLEANUP DUPLICATE AND UNUSED FILES
# Rack Cradle System V3.0
# ========================================

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "CLEANING UP DUPLICATE/UNUSED FILES" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

$baseDir = "c:\xampp74\htdocs\web-gasra-v3\application"
$deletedCount = 0
$errorCount = 0

# Function to delete file safely
function Remove-FileSafely {
    param($filePath, $description)
    
    if (Test-Path $filePath) {
        try {
            Remove-Item $filePath -Force
            Write-Host "[OK] Deleted: $description" -ForegroundColor Green
            return $true
        } catch {
            Write-Host "[ERROR] Failed to delete: $description" -ForegroundColor Red
            Write-Host "  Error: $($_.Exception.Message)" -ForegroundColor Yellow
            return $false
        }
    } else {
        Write-Host "[SKIP] Not found: $description" -ForegroundColor Yellow
        return $false
    }
}

# Function to delete folder recursively
function Remove-FolderSafely {
    param($folderPath, $description)
    
    if (Test-Path $folderPath) {
        try {
            Remove-Item $folderPath -Recurse -Force
            Write-Host "[OK] Deleted folder: $description" -ForegroundColor Green
            return $true
        } catch {
            Write-Host "[ERROR] Failed to delete folder: $description" -ForegroundColor Red
            Write-Host "  Error: $($_.Exception.Message)" -ForegroundColor Yellow
            return $false
        }
    } else {
        Write-Host "[SKIP] Folder not found: $description" -ForegroundColor Yellow
        return $false
    }
}

Write-Host "STEP 1: Deleting OLD/DUPLICATE Controllers..." -ForegroundColor Cyan
Write-Host "---------------------------------------------"

$controllers = @(
    @{Path="$baseDir\controllers\Craddle_v2.php"; Desc="Craddle_v2.php (OLD system, replaced by Transaction.php)"},
    @{Path="$baseDir\controllers\Pengiriman.php"; Desc="Pengiriman.php (Duplicate of Transaction.php)"},
    @{Path="$baseDir\controllers\Pengiriman_rack.php"; Desc="Pengiriman_rack.php (Duplicate of Transaction.php)"},
    @{Path="$baseDir\controllers\Welcome.php"; Desc="Welcome.php (Default CodeIgniter, unused)"},
    @{Path="$baseDir\controllers\Test_model_controller.php"; Desc="Test_model_controller.php (Testing file, not needed)"}
)

foreach ($item in $controllers) {
    if (Remove-FileSafely -filePath $item.Path -description $item.Desc) {
        $deletedCount++
    }
}

Write-Host ""
Write-Host "STEP 2: Deleting OLD/DUPLICATE Models..." -ForegroundColor Cyan
Write-Host "-----------------------------------------"

$models = @(
    @{Path="$baseDir\models\Craddle_v2_model.php"; Desc="Craddle_v2_model.php (OLD system)"},
    @{Path="$baseDir\models\Craddle_simple_model.php"; Desc="Craddle_simple_model.php (OLD system)"},
    @{Path="$baseDir\models\Pengiriman_model.php"; Desc="Pengiriman_model.php (Duplicate of Transaction_model.php)"},
    @{Path="$baseDir\models\Pengiriman_rack_model.php"; Desc="Pengiriman_rack_model.php (Duplicate)"},
    @{Path="$baseDir\models\Test_model.php"; Desc="Test_model.php (Testing file, not needed)"}
)

foreach ($item in $models) {
    if (Remove-FileSafely -filePath $item.Path -description $item.Desc) {
        $deletedCount++
    }
}

Write-Host ""
Write-Host "STEP 3: Deleting UNUSED Views..." -ForegroundColor Cyan
Write-Host "---------------------------------"

# Delete individual file
if (Remove-FileSafely -filePath "$baseDir\views\welcome_message.php" -description "welcome_message.php (Default CodeIgniter)") {
    $deletedCount++
}

# Delete entire folders
$viewFolders = @(
    @{Path="$baseDir\views\craddle_v2"; Desc="craddle_v2/ (OLD system views - 4 files)"},
    @{Path="$baseDir\views\pengiriman"; Desc="pengiriman/ (Duplicate views - 4 files)"}
)

foreach ($folder in $viewFolders) {
    if (Remove-FolderSafely -folderPath $folder.Path -description $folder.Desc) {
        $deletedCount++
    }
}

Write-Host ""
Write-Host "STEP 4: Deleting UNUSED/OLD Jadwal Module..." -ForegroundColor Cyan
Write-Host "---------------------------------------------"

# Hapus Jadwal controller (sistem lama)
if (Remove-FileSafely -filePath "$baseDir\controllers\Jadwal.php" -description "Jadwal.php (OLD scheduling system, replaced by Predictive)") {
    $deletedCount++
}

# Hapus Jadwal views folder
if (Remove-FolderSafely -folderPath "$baseDir\views\jadwal" -description "jadwal/ (OLD scheduling views - 3 files)") {
    $deletedCount++
}

Write-Host ""
Write-Host "STEP 5: Deleting FPV Calculator (Optional Module)..." -ForegroundColor Cyan
Write-Host "----------------------------------------------------"

# Note: Ini optional, hapus jika tidak dipakai
$fpvChoice = Read-Host "Delete FPV Calculator module? (y/n) [Press Enter to KEEP it]"

if ($fpvChoice -eq 'y') {
    if (Remove-FileSafely -filePath "$baseDir\controllers\Fpv_calculator.php" -description "Fpv_calculator.php") {
        $deletedCount++
    }
    
    if (Remove-FileSafely -filePath "$baseDir\models\Fpv_calculator_model.php" -description "Fpv_calculator_model.php") {
        $deletedCount++
    }
    
    if (Remove-FolderSafely -folderPath "$baseDir\views\fpv_calculator" -description "fpv_calculator/ views") {
        $deletedCount++
    }
    
    Write-Host "[INFO] FPV Calculator module deleted" -ForegroundColor Green
} else {
    Write-Host "[INFO] FPV Calculator module KEPT (still active)" -ForegroundColor Yellow
}

Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "CLEANUP SUMMARY" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "Files/Folders Deleted: $deletedCount" -ForegroundColor Green
Write-Host ""

Write-Host "REMAINING ACTIVE MODULES:" -ForegroundColor Yellow
Write-Host "  ✓ Dashboard (Main operational dashboard)" -ForegroundColor Green
Write-Host "  ✓ Transaction (NEW unified transaction system)" -ForegroundColor Green
Write-Host "  ✓ Monitoring (Tabung siluman detection)" -ForegroundColor Green
Write-Host "  ✓ Billing (Invoice generation)" -ForegroundColor Green
Write-Host "  ✓ Alert_system (Multi-level alerts)" -ForegroundColor Green
Write-Host "  ✓ Predictive (Traffic-aware delivery prediction)" -ForegroundColor Green
Write-Host "  ✓ Master (Customer and rack management)" -ForegroundColor Green
Write-Host "  ✓ Report (PDF/Excel generation)" -ForegroundColor Green
Write-Host ""
if ($fpvChoice -ne 'y') {
    Write-Host "  ✓ FPV Calculator (Gas volume calculator)" -ForegroundColor Green
}
Write-Host ""

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "CLEANUP COMPLETED!" -ForegroundColor Cyan
Write-Host "System is now cleaner and optimized." -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Pause untuk user bisa baca
Write-Host "Press any key to exit..." -ForegroundColor Gray
$null = $Host.UI.RawUI.ReadKey('NoEcho,IncludeKeyDown')
