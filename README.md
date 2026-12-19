# WEBSITE TÌM KIẾM VIỆC LÀM VÀ TUYỂN DỤNG SINH VIÊN (JOB PORTAL)

Hệ thống hỗ trợ kết nối sinh viên tìm kiếm việc làm, thực tập với các doanh nghiệp/nhà tuyển dụng, tích hợp quy trình nộp CV trực tuyến và kiểm duyệt tin tuyển dụng dành cho quản trị viên.

---

## 1. Thông tin sinh viên thực hiện
- **Họ và tên:** Nguyễn Trọng Tài
- **MSSV:** 170123869
- **Lớp:** DX23TT13
- **Email:** taint171090@tvu-onschool.edu.vn
- **Số điện thoại:** 0342843235
- **Giảng viên hướng dẫn:** TS.Nguyễn Nhứt lam

---

## 2. Cấu trúc thư mục Repository
Cây thư mục được tổ chức theo đúng quy định quản lý đồ án:

```text
job-portal/
├── progress-report/        # Báo cáo tiến độ thực hiện đồ án hàng tuần
│   └── week-01.pdf
├── scr/                    # Mã nguồn chính của hệ thống
│   ├── backend/            # RESTful API viết bằng Laravel (PHP)
│   └── frontend/           # Giao diện SPA viết bằng Vue 3
├── setup/                  # File cài đặt và cơ sở dữ liệu mẫu
│   └── job_portal.sql      # File xuất CSDL MySQL kèm dữ liệu mẫu
├── thesis/                 # Tài liệu văn bản báo cáo đồ án
│   ├── abs/                # Slide thuyết trình (.pptx), video demo
│   ├── doc/                # Báo cáo đồ án bản Word (.docx)
│   ├── html/               # Tài liệu dạng web (nếu có)
│   ├── pdf/                # Báo cáo đồ án bản PDF (.pdf)
│   └── refs/               # Tài liệu tham khảo
├── .gitignore              # Loại trừ các thư mục thư viện nặng (vendor, node_modules)
└── README.md               # Tài liệu hướng dẫn tổng quan và cài đặt dự án
```

---

## 3. Công nghệ sử dụng
- **Backend:** PHP 8.x, Laravel Framework, Laravel Sanctum (Authentication)
- **Frontend:** Vue 3 (Composition API), Vite, Vue Router, Pinia, Axios
- **Cơ sở dữ liệu:** MySQL (Laragon)

---

## 4. Chức năng chính của hệ thống
- **Sinh viên (Ứng viên):** Đăng ký/Đăng nhập, tìm kiếm & lọc việc làm (theo từ khóa, loại hình, địa điểm), xem chi tiết công việc, tải lên hồ sơ CV (PDF) để ứng tuyển.
- **Nhà tuyển dụng:** Đăng tin tuyển dụng mới, quản lý danh sách tin đăng, xem và duyệt hồ sơ ứng tuyển của sinh viên.
- **Quản trị viên (Admin):** Kiểm duyệt tin tuyển dụng (`pending` / `approved`), quản lý người dùng và doanh nghiệp.

---

## 5. Hướng dẫn cài đặt và chạy chương trình

### Yêu cầu môi trường
- **Laragon** (hoặc XAMPP) có sẵn PHP >= 8.1 và MySQL
- **Composer**
- **Node.js** (khuyên dùng bản LTS >= 18)

### Bước 1: Clone Repository
```bash
git clone <link-github-repository-cua-ban>
cd job-portal
```

### Bước 2: Khởi tạo Cơ sở dữ liệu
1. Mở **Laragon** và bấm **Start All**.
2. Mở **HeidiSQL** (hoặc phpMyAdmin), tạo database mới tên `job_portal` (hoặc import trực tiếp file `setup/job_portal.sql` vì file đã có sẵn lệnh tạo database và dữ liệu mẫu).

### Bước 3: Cài đặt và chạy Backend (Laravel)
Mở Terminal tại thư mục gốc dự án và chạy các lệnh sau:
```bash
cd scr/backend
composer install
cp .env.example .env
php artisan key:generate
```
Mở file `.env` trong `scr/backend/` và kiểm tra thông số kết nối database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=job_portal
DB_USERNAME=root
DB_PASSWORD=
```
Sau đó tạo liên kết lưu trữ CV và khởi chạy server Backend:
```bash
php artisan storage:link
php artisan serve
```
*(Backend sẽ chạy tại địa chỉ: `http://127.0.0.1:8000`)*

### Bước 4: Cài đặt và chạy Frontend (Vue 3)
Mở một cửa sổ **Terminal thứ hai** tại thư mục gốc dự án và chạy:
```bash
cd scr/frontend
npm install
npm run dev
```
*(Truy cập giao diện web tại địa chỉ hiển thị trên Terminal, mặc định là: `http://localhost:5173`)*

---

## 6. Tài khoản trải nghiệm mẫu
*(Dữ liệu có sẵn sau khi import `setup/job_portal.sql`)*

| Vai trò | Email đăng nhập | Mật khẩu |
| :--- | :--- | :--- |
| **Quản trị viên (Admin)** | `admin@gmail.com` | `123456` |
| **Nhà tuyển dụng** | `hr@gmail.com` | `123456` |
| **Sinh viên** | `sv@gmail.com` | `123456` |

---

## 7. Tiến độ thực hiện
- [x] Khởi tạo cấu trúc dự án, cấu hình GitHub & báo cáo tuần 01
- [x] Thiết kế CSDL, xây dựng API & giao diện các phân hệ chính
- [ ] Hoàn thiện cuốn báo cáo đồ án (`thesis/doc`, `thesis/pdf`) và slide thuyết trình (`thesis/abs`)
