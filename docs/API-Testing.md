# Dokumentasi Pengujian API
## Sistem Pengajuan Cuti Karyawan

### 1. Informasi Pengujian

- Framework: Laravel 13
- Autentikasi: Laravel Passport
- Tools: Postman
- Base URL: `http://127.0.0.1:8001/api`

## 2. Pengujian Autentikasi dan Role Karyawan

### 2.1 Login Karyawan Berhasil
Status: 200 OK

![Login Karyawan](screenshots/01-login-karyawan.png)

### 2.2 Login Gagal
Status: 401 Unauthorized

![Login Gagal](screenshots/02-login-gagal.png)

### 2.3 Dashboard Karyawan
Status: 200 OK

![Dashboard Karyawan](screenshots/03-dashboard-karyawan.png)

### 2.4 Karyawan Ditolak Mengakses Dashboard HRD
Status: 403 Forbidden

![Karyawan Forbidden](screenshots/04-karyawan-forbidden.png)

### 2.5 Logout
Status: 200 OK

![Logout](screenshots/05-logout.png)

### 2.6 Token Setelah Logout
Status: 401 Unauthorized

![Token Invalid](screenshots/06-token-invalid.png)

## 3. Pengujian Role Atasan

### 3.1 Dashboard Atasan
Status: 200 OK

![Dashboard Atasan](screenshots/07-dashboard-atasan.png)

### 3.2 Atasan Ditolak Mengakses Dashboard HRD
Status: 403 Forbidden

![Atasan Forbidden](screenshots/08-atasan-forbidden.png)

## 4. Pengujian Role HRD

### 4.1 Dashboard HRD
Status: 200 OK

![Dashboard HRD](screenshots/09-dashboard-hrd.png)

### 4.2 HRD Ditolak Mengakses Dashboard Atasan
Status: 403 Forbidden

![HRD Forbidden](screenshots/10-hrd-forbidden.png)

## 5. Pengujian Endpoint Me

### Mengambil Data User dengan Token
![Me Success](screenshots/11-me-success.png)

### Mengakses Endpoint Tanpa Token
![Me Unauthorized](screenshots/12-me-unauthorized.png)

## 6. Pengujian Registrasi User

### Registrasi Berhasil
![Register Success](screenshots/13-register-success.png)

### Registrasi dengan Email Duplikat
![Register Duplicate Email](screenshots/14-register-duplicate-email.png)

### Registrasi dengan Password Tidak Cocok
![Register Password Mismatch](screenshots/15-register-password-mismatch.png)

### Registrasi dengan Role Tidak Valid
![Register Invalid Role](screenshots/16-register-invalid-role.png)

### 7. Kesimpulan

Berdasarkan pengujian menggunakan Postman, fitur autentikasi Laravel Passport dan middleware role berhasil berjalan sesuai skenario. Pengguna dapat mengakses endpoint sesuai role masing-masing, sedangkan akses ke endpoint dengan role yang tidak sesuai ditolak oleh sistem.    