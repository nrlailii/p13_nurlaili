<#
Automatisasi pembuatan Virtual Host untuk Laragon
Usage (run as admin or the script will relaunch as admin):
    .\create_laragon_vhost.ps1 -Domain p13_agustin.test -ProjectPath "C:\laragon\www\P13_AGUSTIN"
#>
param(
    [string]$Domain = "p13_agustin.test",
    [string]$ProjectPath = "C:\laragon\www\P13_AGUSTIN"
)

function Ensure-Admin {
    $current = [Security.Principal.WindowsIdentity]::GetCurrent()
    $principal = New-Object Security.Principal.WindowsPrincipal($current)
    if (-not $principal.IsInRole([Security.Principal.WindowsBuiltInRole]::Administrator)) {
        Write-Host "Mencoba menjalankan ulang script dengan hak admin..." -ForegroundColor Yellow
        $psi = New-Object System.Diagnostics.ProcessStartInfo
        $psi.FileName = "powershell"
        $psi.Arguments = "-NoProfile -ExecutionPolicy Bypass -File `"$PSCommandPath`" -Domain $Domain -ProjectPath `"$ProjectPath`""
        $psi.Verb = "runas"
        try { [System.Diagnostics.Process]::Start($psi) | Out-Null } catch { Write-Error "Gagal meminta elevasi. Jalankan PowerShell sebagai Administrator kemudian ulangi."; exit 1 }
        exit 0
    }
}

Ensure-Admin

$hostsPath = "$env:SystemRoot\System32\drivers\etc\hosts"
$laragonRoot = "C:\laragon"

# 1) Salin .env.laragon ke .env di project
$envLaragon = Join-Path $ProjectPath ".env.laragon"
$envTarget = Join-Path $ProjectPath ".env"
if (Test-Path $envLaragon) {
    Copy-Item -Force -Path $envLaragon -Destination $envTarget
    Write-Host "Menyalin $envLaragon -> $envTarget"
} else {
    Write-Warning ".env.laragon tidak ditemukan di $ProjectPath. Lewati salin .env." 
}

# 2) Tambah entry hosts jika belum ada
$entry = "127.0.0.1`t$Domain"
$hostsContent = Get-Content -Raw -Path $hostsPath -ErrorAction SilentlyContinue
if ($hostsContent -notmatch "(^|\s)$Domain($|\s)") {
    Add-Content -Path $hostsPath -Value "`n# Added by create_laragon_vhost.ps1`n$entry`n"
    Write-Host "Menambahkan entry hosts: $entry"
} else {
    Write-Host "Entry hosts untuk $Domain sudah ada."
}

# 3) Buat konfigurasi untuk Apache (jika ada)
$apacheSites = Join-Path $laragonRoot "etc\apache2\sites-enabled"
if (Test-Path $apacheSites) {
    $apacheConfPath = Join-Path $apacheSites ("$Domain.conf")
    $apacheConf = @"
<VirtualHost *:80>
    ServerName $Domain
    DocumentRoot "$ProjectPath\public"
    <Directory "$ProjectPath\public">
        AllowOverride All
        Require all granted
    </Directory>
    ErrorLog "${laragonRoot}/log/$Domain-error.log"
    CustomLog "${laragonRoot}/log/$Domain-access.log" common
</VirtualHost>
"@
    Set-Content -Path $apacheConfPath -Value $apacheConf -Encoding UTF8
    Write-Host "Konfigurasi Apache ditulis ke: $apacheConfPath"
} else {
    Write-Host "Apache sites-enabled tidak ditemukan di $apacheSites (Lewati Apache)." -ForegroundColor Yellow
}

# 4) Buat konfigurasi untuk Nginx (jika ada)
$nginxSites = Join-Path $laragonRoot "etc\nginx\sites-enabled"
if (Test-Path $nginxSites) {
    $nginxConfPath = Join-Path $nginxSites ("$Domain.conf")
    $nginxConf = @"
server {
    listen 80;
    server_name $Domain;
    root "$ProjectPath/public";
    index index.php index.html index.htm;

    location / {
        try_files \$uri \$uri/ /index.php?\$query_string;
    }

    location ~ \.php$ {
        include fastcgi_params;
        fastcgi_pass 127.0.0.1:9000;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME \$document_root\$fastcgi_script_name;
    }

    location ~ /\.ht {
        deny all;
    }
}
"@
    Set-Content -Path $nginxConfPath -Value $nginxConf -Encoding UTF8
    Write-Host "Konfigurasi Nginx ditulis ke: $nginxConfPath"
} else {
    Write-Host "Nginx sites-enabled tidak ditemukan di $nginxSites (Lewati Nginx)." -ForegroundColor Yellow
}

Write-Host "Selesai. Silakan restart Laragon (atau Apache/Nginx) melalui UI Laragon agar perubahan berlaku." -ForegroundColor Green
Write-Host "Akses: http://$Domain"
