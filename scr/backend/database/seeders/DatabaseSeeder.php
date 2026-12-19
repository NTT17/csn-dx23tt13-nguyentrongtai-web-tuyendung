<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Job;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\User::create([
    'name' => 'Quản trị viên Hệ thống',
    'email' => 'admin@gmail.com',
    'password' => bcrypt('123456'),
    'role' => 'admin',
]);

\App\Models\User::create([
    'name' => 'HR Công ty ABC',
    'email' => 'hr@gmail.com',
    'password' => bcrypt('123456'),
    'role' => 'employer',
]);

\App\Models\User::create([
    'name' => 'Nguyễn Văn Sinh Viên',
    'email' => 'sv@gmail.com',
    'password' => bcrypt('123456'),
    'role' => 'student',
]);
        $company1 = Company::create([
            'name'        => 'Công ty Công nghệ ABC',
            'location'    => 'TP. Hồ Chí Minh',
            'description' => 'Chuyên phát triển phần mềm web và mobile.',
        ]);

        $company2 = Company::create([
            'name'        => 'Tập đoàn Viễn thông XYZ',
            'location'    => 'Hà Nội',
            'description' => 'Cung cấp giải pháp hạ tầng mạng và dữ liệu.',
        ]);

        Job::create([
            'company_id'  => $company1->id,
            'title'       => 'Thực tập sinh Lập trình Web (Laravel / Vue)',
            'job_type'    => 'internship',
            'location'    => 'TP. Hồ Chí Minh',
            'salary'      => '4.000.000 - 6.000.000 VNĐ',
            'deadline'    => '2026-12-31',
            'description' => 'Hỗ trợ phát triển tính năng web dưới sự hướng dẫn của Senior.',
        ]);

        Job::create([
            'company_id'  => $company2->id,
            'title'       => 'Cộng tác viên Thiết kế UI/UX (Part-time)',
            'job_type'    => 'part_time',
            'location'    => 'Hà Nội',
            'salary'      => '50.000 VNĐ / giờ',
            'deadline'    => '2026-11-30',
            'description' => 'Thiết kế giao diện ứng dụng di động linh hoạt thời gian.',
        ]);

        Job::create([
            'company_id'  => $company1->id,
            'title'       => 'Fresher Backend PHP Developer',
            'job_type'    => 'full_time',
            'location'    => 'Đà Nẵng',
            'salary'      => '10.000.000 - 14.000.000 VNĐ',
            'deadline'    => '2026-12-15',
            'description' => 'Xây dựng hệ thống REST API hiệu năng cao.',
        ]);
    }
}