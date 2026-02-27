# Money Manager - Automated Setup Script
# This script helps you set up the project quickly

Write-Host "================================" -ForegroundColor Cyan
Write-Host "  Money Manager Setup Script" -ForegroundColor Cyan
Write-Host "================================" -ForegroundColor Cyan
Write-Host ""

# Check for XAMPP
$xamppPath = "C:\xampp"
$xamppControl = "$xamppPath\xampp-control.exe"
$xamppHtdocs = "$xamppPath\htdocs"

# Check for WAMP
$wampPath = "C:\wamp64"
$wampManager = "$wampPath\wampmanager.exe"
$wampWww = "$wampPath\www"

$serverFound = $false
$targetPath = ""
$serverType = ""

# Detect server
if (Test-Path $xamppControl) {
    Write-Host "[OK] XAMPP detected at $xamppPath" -ForegroundColor Green
    $serverFound = $true
    $targetPath = $xamppHtdocs
    $serverType = "XAMPP"
} elseif (Test-Path $wampManager) {
    Write-Host "[OK] WAMP detected at $wampPath" -ForegroundColor Green
    $serverFound = $true
    $targetPath = $wampWww
    $serverType = "WAMP"
} else {
    Write-Host "[!] No server detected (XAMPP/WAMP)" -ForegroundColor Yellow
    Write-Host ""
    Write-Host "Please install one of the following:" -ForegroundColor Yellow
    Write-Host "1. XAMPP: https://www.apachefriends.org/download.html" -ForegroundColor White
    Write-Host "2. WAMP: https://www.wampserver.com/en/" -ForegroundColor White
    Write-Host ""
    Write-Host "After installation, run this script again." -ForegroundColor Yellow
    Write-Host ""
    Read-Host "Press Enter to exit"
    exit
}

Write-Host ""

# Check if server is running
$apacheRunning = Get-Process | Where-Object {$_.ProcessName -like "*apache*" -or $_.ProcessName -like "*httpd*"}
$mysqlRunning = Get-Process | Where-Object {$_.ProcessName -like "*mysql*"}

if (-not $apacheRunning) {
    Write-Host "[!] Apache is not running" -ForegroundColor Yellow
    Write-Host "    Please start Apache in $serverType Control Panel" -ForegroundColor Yellow
}

if (-not $mysqlRunning) {
    Write-Host "[!] MySQL is not running" -ForegroundColor Yellow
    Write-Host "    Please start MySQL in $serverType Control Panel" -ForegroundColor Yellow
}

if ($apacheRunning -and $mysqlRunning) {
    Write-Host "[OK] Apache and MySQL are running" -ForegroundColor Green
}

Write-Host ""

# Copy project files
$sourcePath = "$PSScriptRoot\dets"
$destPath = "$targetPath\dets"

Write-Host "Copying project files..." -ForegroundColor Cyan

if (Test-Path $sourcePath) {
    try {
        # Remove old files if exist
        if (Test-Path $destPath) {
            Write-Host "Removing old files..." -ForegroundColor Yellow
            Remove-Item -Path $destPath -Recurse -Force
        }
        
        # Copy new files
        Copy-Item -Path $sourcePath -Destination $targetPath -Recurse -Force
        Write-Host "[OK] Project files copied to $destPath" -ForegroundColor Green
    } catch {
        Write-Host "[ERROR] Failed to copy files: $_" -ForegroundColor Red
        Read-Host "Press Enter to exit"
        exit
    }
} else {
    Write-Host "[ERROR] Source folder not found: $sourcePath" -ForegroundColor Red
    Read-Host "Press Enter to exit"
    exit
}

Write-Host ""
Write-Host "================================" -ForegroundColor Cyan
Write-Host "  Setup Complete!" -ForegroundColor Green
Write-Host "================================" -ForegroundColor Cyan
Write-Host ""

Write-Host "Next Steps:" -ForegroundColor Yellow
Write-Host ""
Write-Host "1. Make sure Apache and MySQL are running in $serverType" -ForegroundColor White
Write-Host ""
Write-Host "2. Create Database:" -ForegroundColor White
Write-Host "   - Open: http://localhost/phpmyadmin" -ForegroundColor Cyan
Write-Host "   - Create database: detsdb" -ForegroundColor Cyan
Write-Host "   - Import SQL file from: $PSScriptRoot\SQL File\detsdb.sql" -ForegroundColor Cyan
Write-Host ""
Write-Host "3. Access the Application:" -ForegroundColor White
Write-Host "   Modern UI (NEW):" -ForegroundColor Green
Write-Host "   - User Login:  http://localhost/dets/modern-index.php" -ForegroundColor Cyan
Write-Host "   - Register:    http://localhost/dets/modern-register.php" -ForegroundColor Cyan
Write-Host "   - Admin Login: http://localhost/dets/admin/modern-admin-login.php" -ForegroundColor Cyan
Write-Host ""
Write-Host "   Original UI:" -ForegroundColor Yellow
Write-Host "   - User Login:  http://localhost/dets/index.php" -ForegroundColor Cyan
Write-Host ""
Write-Host "4. Create Admin Account (Run in phpMyAdmin):" -ForegroundColor White
Write-Host "   INSERT INTO tbladmin (UserName, Password, Email)" -ForegroundColor Cyan
Write-Host "   VALUES ('admin', MD5('admin123'), 'admin@moneymanager.com');" -ForegroundColor Cyan
Write-Host ""

# Try to open browser
Write-Host "Would you like to open phpMyAdmin now? (Y/N)" -ForegroundColor Yellow
$response = Read-Host

if ($response -eq "Y" -or $response -eq "y") {
    Start-Process "http://localhost/phpmyadmin"
    Write-Host "Opening phpMyAdmin..." -ForegroundColor Green
}

Write-Host ""
Write-Host "For detailed instructions, see: SETUP_AND_RUN.md" -ForegroundColor White
Write-Host ""
Read-Host "Press Enter to exit"
