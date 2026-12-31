# Dokumentasi Pengujian API
## Sistem Pengajuan Cuti Karyawan

## 1. Informasi Pengujian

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

## 7. Pengujian CRUD Jenis Cuti (`leave_types`)

### 7.1 Mengambil Semua Data Jenis Cuti
Method: GET
Endpoint: `/api/leave-types`
Status: 200 OK

![Get Leave Types](screenshots/17-leave-types-index.png)

### 7.2 Menambahkan Jenis Cuti
Method: POST
Endpoint: `/api/leave-types`
Status: 201 Created

![Store Leave Type](screenshots/18-leave-types-store.png)

### 7.3 Mengambil Data Berdasarkan ID
Method: GET
Endpoint: `/api/leave-types/{id}`
Status: 200 OK

![Show Leave Type](screenshots/19-leave-types-show.png)

### 7.4 Memperbarui Jenis Cuti
Method: PUT
Endpoint: `/api/leave-types/{id}`
Status: 200 OK

![Update Leave Type](screenshots/20-leave-types-update.png)

### 7.5 Menghapus Jenis Cuti
Method: DELETE
Endpoint: `/api/leave-types/{id}`
Status: 200 OK

![Delete Leave Type](screenshots/21-leave-types-destroy.png)

### 7.6 Validasi Nama Wajib Diisi
Method: POST
Status: 422 Unprocessable Entity

![Validation Name](screenshots/22-leave-types-validation-name.png)

### 7.7 Validasi Kuota Minimal Nol
Method: POST
Status: 422 Unprocessable Entity

![Validation Quota](screenshots/23-leave-types-validation-quota.png)

### 7.8 Validasi Kuota Harus Integer
Method: POST
Status: 422 Unprocessable Entity

![Validation Integer](screenshots/24-leave-types-validation-integer.png)

### 7.9 Validasi Saat Memperbarui Data
Method: PUT
Status: 422 Unprocessable Entity

![Validation Update](screenshots/25-leave-types-validation-update.png)

### 7.10 Data Jenis Cuti Tidak Ditemukan
Method: GET
Endpoint: `/api/leave-types/999`
Status: 404 Not Found

![Leave Type Not Found](screenshots/26-leave-types-not-found.png)

## 8. Pengujian CRUD Pengajuan Cuti (`leave_requests`)

### 8.1 Mengambil Semua Data Pengajuan Cuti
Method: GET  
Endpoint: `/api/leave-requests`  
Status: 200 OK

![Get Leave Requests](screenshots/27-leave-requests-index.png)

### 8.2 Menambahkan Pengajuan Cuti
Method: POST  
Endpoint: `/api/leave-requests`  
Status: 201 Created

![Store Leave Request](screenshots/28-leave-requests-store.png)

### 8.3 Mengambil Data Berdasarkan ID
Method: GET  
Endpoint: `/api/leave-requests/{id}`  
Status: 200 OK

![Show Leave Request](screenshots/29-leave-requests-show.png)

### 8.4 Memperbarui Pengajuan Cuti
Method: PUT  
Endpoint: `/api/leave-requests/{id}`  
Status: 200 OK

![Update Leave Request](screenshots/30-leave-requests-update.png)

### 8.5 Menghapus Pengajuan Cuti
Method: DELETE  
Endpoint: `/api/leave-requests/{id}`  
Status: 200 OK

![Delete Leave Request](screenshots/31-leave-requests-destroy.png)

### 8.6 Validasi Tanggal dan Alasan Pengajuan
Method: POST  
Endpoint: `/api/leave-requests`  
Status: 422 Unprocessable Entity

![Validation Date and Reason](screenshots/32-leave-requests-validation-date-reason.png)

### 8.7 Validasi Foreign Key
Method: POST  
Endpoint: `/api/leave-requests`  
Status: 422 Unprocessable Entity

![Validation Foreign Keys](screenshots/33-leave-requests-validation-foreign-keys.png)

### 8.8 Data Pengajuan Cuti Tidak Ditemukan
Method: GET  
Endpoint: `/api/leave-requests/999`  
Status: 404 Not Found

![Leave Request Not Found](screenshots/34-leave-requests-not-found.png)

## 9. Pengujian CRUD Jatah Cuti (`leave_balances`)

### 9.1 Mengambil Semua Data Jatah Cuti
Method: GET  
Endpoint: `/api/leave-balances`  
Status: 200 OK  

![Get Leave Balances](screenshots/35-leave-balances-index.png)

### 9.2 Menambahkan Jatah Cuti
Method: POST  
Endpoint: `/api/leave-balances`  
Status: 201 Created  

![Store Leave Balance](screenshots/36-leave-balances-store.png)

### 9.3 Mengambil Data Berdasarkan ID
Method: GET  
Endpoint: `/api/leave-balances/{id}`  
Status: 200 OK  

![Show Leave Balance](screenshots/37-leave-balances-show.png)

### 9.4 Memperbarui Jatah Cuti
Method: PUT  
Endpoint: `/api/leave-balances/{id}`  
Status: 200 OK  

![Update Leave Balance](screenshots/38-leave-balances-update.png)

### 9.5 Menghapus Jatah Cuti
Method: DELETE  
Endpoint: `/api/leave-balances/{id}`  
Status: 200 OK  

![Delete Leave Balance](screenshots/39-leave-balances-destroy.png)

### 9.6 Validasi Input
Method: POST  
Endpoint: `/api/leave-balances`  
Status: 422 Unprocessable Entity  

![Validation Leave Balance](screenshots/40-leave-balances-validation.png)

### 9.7 Validasi Foreign Key
Method: POST  
Endpoint: `/api/leave-balances`  
Status: 422 Unprocessable Entity  

![Validation Foreign Keys](screenshots/41-leave-balances-validation-foreign-keys.png)

### 9.8 Data Jatah Cuti Tidak Ditemukan
Method: GET  
Endpoint: `/api/leave-balances/999`  
Status: 404 Not Found  

![Leave Balance Not Found](screenshots/42-leave-balances-not-found.png)

### 9.9 Duplikasi Jatah Cuti
Method: POST  
Endpoint: `/api/leave-balances`  
Status: 422 Unprocessable Entity  

![Duplicate Leave Balance](screenshots/43-leave-balances-duplicate.png)

## 10. Pengujian CRUD Hari Libur (`holidays`)

### 10.1 Menambahkan Hari Libur
Method: POST  
Endpoint: `/api/holidays`  
Status: 201 Created  

![Store Holiday](screenshots/44-holidays-store.png)

### 10.2 Mengambil Data Hari Libur
Method: GET  
Endpoint: `/api/holidays`  
Status: 200 OK  

![Show Holiday](screenshots/45-holidays-show.png)

### 10.3 Memperbarui Hari Libur
Method: PUT  
Endpoint: `/api/holidays/{id}`  
Status: 200 OK  

![Update Holiday](screenshots/46-holidays-update.png)

### 10.4 Menghapus Hari Libur
Method: DELETE  
Endpoint: `/api/holidays/{id}`  
Status: 200 OK  

![Delete Holiday](screenshots/47-holidays-destroy.png)

### 10.5 Validasi Input Kosong
Method: POST  
Endpoint: `/api/holidays`  
Status: 422 Unprocessable Entity  

![Holiday Empty Validation](screenshots/48-holidays-validation-empty.png)

### 10.6 Validasi Format Tanggal
Method: POST  
Endpoint: `/api/holidays`  
Status: 422 Unprocessable Entity  

![Holiday Date Validation](screenshots/49-holidays-validation-date.png)

### 10.7 Validasi Nama Hari Libur
Method: POST  
Endpoint: `/api/holidays`  
Status: 422 Unprocessable Entity  

![Holiday Name Validation](screenshots/50-holidays-validation-name.png)

### 10.8 Data Hari Libur Tidak Ditemukan
Method: GET  
Endpoint: `/api/holidays/999`  
Status: 404 Not Found  

![Holiday Not Found](screenshots/51-holidays-not-found.png)

## 11. Pengujian CRUD Persetujuan (approvals)

### 11.1 Menampilkan Seluruh Persetujuan
- Method: GET
- Endpoint: `/api/approvals`
- Hasil: Berhasil menampilkan seluruh data persetujuan dengan status 200 OK.

![Daftar Persetujuan](screenshots/52-approvals-index.png)

### 11.2 Menambahkan Persetujuan
- Method: POST
- Endpoint: `/api/approvals`
- Hasil: Berhasil menambahkan data persetujuan dengan status 201 Created.

![Tambah Persetujuan](screenshots/53-approvals-store.png)

### 11.3 Menampilkan Detail Persetujuan
- Method: GET
- Endpoint: `/api/approvals/{id}`
- Hasil: Berhasil menampilkan detail persetujuan dengan status 200 OK.

![Detail Persetujuan](screenshots/54-approvals-show.png)

### 11.4 Memperbarui Persetujuan
- Method: PUT
- Endpoint: `/api/approvals/{id}`
- Hasil: Berhasil memperbarui data persetujuan dengan status 200 OK.

![Update Persetujuan](screenshots/55-approvals-update.png)

### 11.5 Menghapus Persetujuan
- Method: DELETE
- Endpoint: `/api/approvals/{id}`
- Hasil: Berhasil menghapus data persetujuan dengan status 200 OK.

![Hapus Persetujuan](screenshots/56-approvals-destroy.png)

### 11.6 Pengujian Validasi Persetujuan
- Method: POST
- Endpoint: `/api/approvals`
- Hasil: Sistem menolak data yang tidak sesuai aturan validasi dengan status 422 Unprocessable Content.

![Validasi Persetujuan](screenshots/57-approvals-validation.png)

### 11.7 Pengujian Data Persetujuan Tidak Ditemukan
- Method: GET
- Endpoint: `/api/approvals/999`
- Hasil: Sistem mengembalikan status 404 Not Found ketika data persetujuan tidak ditemukan.

![Persetujuan Tidak Ditemukan](screenshots/58-approvals-not-found.png)



## 12. Kesimpulan

Berdasarkan pengujian menggunakan Postman, fitur autentikasi Laravel Passport, middleware role, serta CRUD jenis cuti dan pengajuan cuti berhasil berjalan sesuai skenario. Sistem dapat melakukan penambahan, pengambilan, perubahan, dan penghapusan data, serta menolak data yang tidak memenuhi ketentuan validasi.