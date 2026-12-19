# ĐỒ ÁN CƠ SỞ NGÀNH: WEBSITE TUYỂN DỤNG VIỆC LÀM VÀ THỰC TẬP CHO SINH VIÊN

## 1. Thông tin sinh viên thực hiện
* **Họ và tên:** Nguyễn Trọng Tài
* **Mã số sinh viên:** 170123869
* **Lớp:** DX23TT13
* **Giảng viên hướng dẫn:** TS.Nguyễn Nhứt Lam

---

## 2. Giới thiệu đề tài
Hệ thống hỗ trợ kết nối giữa **Sinh viên** tìm kiếm việc làm/thực tập và **Nhà tuyển dụng** đăng tin tuyển dụng, quản lý hồ sơ ứng tuyển trực tuyến, dưới sự kiểm duyệt của **Quản trị viên (Admin)**.

### Các chức năng chính theo phân quyền:
* **Ứng viên (Sinh viên):** Đăng ký/đăng nhập, tìm kiếm & lọc việc làm theo ngành nghề/địa điểm/mức lương, xem chi tiết tin tuyển dụng, nộp hồ sơ ứng tuyển kèm CV (file PDF), theo dõi trạng thái hồ sơ.
* **Nhà tuyển dụng (Employer):** Đăng ký tài khoản doanh nghiệp, đăng tin tuyển dụng mới, chỉnh sửa/xóa tin, xem danh sách ứng viên nộp hồ sơ, tải CV và duyệt/từ chối ứng viên.
* **Quản trị viên (Admin):** Quản lý danh sách người dùng (Sinh viên & Nhà tuyển dụng), kiểm duyệt tin tuyển dụng, quản lý danh mục ngành nghề/kỹ năng, thống kê tổng quan hệ thống.

---

## 3. Công nghệ sử dụng
* **Backend:** PHP, Laravel Framework (RESTful API, Laravel Sanctum)
* **Frontend:** Vue 3, Vite, Vue Router, Pinia, Axios, Tailwind CSS / Bootstrap
* **Cơ sở dữ liệu:** MySQL
* **Môi trường phát triển:** Laragon, Visual Studio Code

---

## 4. Hướng dẫn cài đặt và chạy dự án (Local)

### Yêu cầu môi trường
* PHP >= 8.1, Composer
* Node.js >= 18.x, NPM
* MySQL (khuyên dùng Laragon hoặc XAMPP)

### Bước 1: Clone dự án về máy
```bash
git clone https://github.com
cd csn-dx23tt13-nguyentrongtai-web-tuyendung
```

### Bước 2: Cài đặt Backend (Laravel)
```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
```
* Mở file `.env` và cấu hình thông tin kết nối cơ sở dữ liệu MySQL (`DB_DATABASE=job_portal`, `DB_USERNAME=root`, `DB_PASSWORD=`).
* Tạo database tên `job_portal` trong MySQL, sau đó chạy lệnh tạo bảng và dữ liệu mẫu:
```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```
*(Backend API mặc định chạy tại: `http://127.0.0.1:8000`)*

### Bước 3: Cài đặt Frontend (Vue 3)
Mở một cửa sổ Terminal mới và chạy:
```bash
cd frontend
npm install
npm run dev
```
*(Frontend mặc định chạy tại: `http://localhost:5173`)*

---

## 5. Tài khoản trải nghiệm mẫu (Seeder)
* **Admin:** `admin@gmail.com` | Mật khẩu: `123456` 
* **Nhà tuyển dụng:** `hr@gmail.com` | Mật khẩu: `123456`
* **Sinh viên:** `sv@gmail.com` | Mật khẩu: `123456`
