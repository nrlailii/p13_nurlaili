Instruksi otomatis untuk membuat Virtual Host di Laragon

1) Tujuan
- Membuat entry pada `C:\Windows\System32\drivers\etc\hosts` untuk domain lokal (default: `p13_agustin.test`).
- Menulis file konfigurasi virtual host untuk Apache dan/atau Nginx di folder Laragon (`C:\laragon\etc\apache2\sites-enabled` atau `C:\laragon\etc\nginx\sites-enabled`).
- Menyalin `.env.laragon` menjadi `.env` di project.

2) Cara pakai
- Buka PowerShell sebagai Administrator.
- Jalankan script dari folder project:

```powershell
cd C:\laragon\www\P13_AGUSTIN\scripts
powershell -ExecutionPolicy Bypass -File .\create_laragon_vhost.ps1 -Domain p13_agustin.test -ProjectPath "C:\laragon\www\P13_AGUSTIN"
```

3) Setelah script selesai
- Restart Laragon (atau restart Apache/Nginx dan MySQL) lewat UI Laragon.
- Buka `http://p13_agustin.test` di browser.

4) Catatan
- Script akan meminta hak Administrator untuk menulis ke file `hosts`.
- Jika Laragon Anda terinstal di lokasi berbeda dari `C:\laragon`, edit script `create_laragon_vhost.ps1` parameter `ProjectPath` dan `laragonRoot` di awal script.
- Jika Anda menggunakan Laragon Auto Virtual Hosts, Anda cukup menyalin project ke `C:\laragon\www` dan menyalin `.env.laragon` ke `.env` lalu restart Laragon.
