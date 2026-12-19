<?php

use App\Models\Application;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

// Lấy danh sách việc làm + Lọc
Route::get('/jobs', function (Request $request) {
   $query = Job::with('company')->where('status', 'approved')->latest();

    // Lọc theo từ khóa (tên việc làm hoặc tên công ty)
    if ($request->filled('q')) {
        $keyword = $request->q;
        $query->where(function ($q) use ($keyword) {
            $q->where('title', 'like', "%{$keyword}%")
              ->orWhereHas('company', function ($c) use ($keyword) {
                  $c->where('name', 'like', "%{$keyword}%");
              });
        });
    }

    // Lọc theo hình thức làm việc
    if ($request->filled('type')) {
        $query->where('job_type', $request->type);
    }

    // Lọc theo địa điểm
    if ($request->filled('location')) {
        $query->where('location', 'like', "%{$request->location}%");
    }

    return $query->get();
});

// 1. Lấy chi tiết 1 công việc theo ID
Route::get('/jobs/{id}', function ($id) {
    return Job::with('company')->findOrFail($id);
});

// 2. Sinh viên nộp đơn ứng tuyển + Upload file CV (PDF)
Route::post('/jobs/{id}/apply', function (Request $request, $id) {
    $job = Job::findOrFail($id);

    $validated = $request->validate([
        'student_name'  => 'required|string|max:255',
        'student_email' => 'required|email|max:255',
        'student_phone' => 'required|string|max:20',
        'cover_letter'  => 'nullable|string',
        'cv'            => 'required|file|mimes:pdf|max:5120', // Chỉ nhận PDF, tối đa 5MB
    ], [
        'cv.mimes' => 'File CV bắt buộc phải là định dạng PDF.',
        'cv.max'   => 'Dung lượng file CV không được vượt quá 5MB.',
    ]);

    // Lưu file vào thư mục storage/app/public/cvs
    $path = $request->file('cv')->store('cvs', 'public');

    $application = Application::create([
        'job_post_id'   => $job->id,
        'student_name'  => $validated['student_name'],
        'student_email' => $validated['student_email'],
        'student_phone' => $validated['student_phone'],
        'cover_letter'  => $validated['cover_letter'] ?? null,
        'cv_path'       => $path,
    ]);

    return response()->json([
        'message' => 'Nộp hồ sơ ứng tuyển thành công!',
        'data'    => $application
    ], 201);
});
// 3. Nhà tuyển dụng đăng tin tuyển dụng mới
Route::post('/employer/jobs', function (Request $request) {
    $validated = $request->validate([
        'company_id'  => 'required|exists:companies,id',
        'title'       => 'required|string|max:255',
        'job_type'    => 'required|in:internship,part_time,full_time',
        'location'    => 'required|string|max:255',
        'salary'      => 'required|string|max:255',
        'deadline'    => 'required|date',
        'description' => 'required|string',
    ]);
     $validated['status'] = 'pending';
    $job = Job::create($validated);

    $job = Job::create($validated);

    return response()->json([
        'message' => 'Đăng tin tuyển dụng thành công!',
        'data'    => $job->load('company')
    ], 201);
});

// 4. Nhà tuyển dụng xem danh sách tất cả hồ sơ sinh viên đã nộp
Route::get('/employer/applications', function () {
    return Application::with('job.company')->latest()->get();
});

// 5. Nhà tuyển dụng cập nhật trạng thái hồ sơ (Duyệt phỏng vấn / Từ chối)
Route::patch('/employer/applications/{id}/status', function (Request $request, $id) {
    $request->validate([
        'status' => 'required|in:pending,reviewed,interviewed,rejected'
    ]);

    $application = Application::findOrFail($id);
    $application->update(['status' => $request->status]);

    return response()->json([
        'message' => 'Đã cập nhật trạng thái hồ sơ!',
        'data'    => $application
    ]);
});
// 6. Đăng ký tài khoản (Sinh viên hoặc Nhà tuyển dụng)
Route::post('/auth/register', function (Request $request) {
    $validated = $request->validate([
        'name'     => 'required|string|max:255',
        'email'    => 'required|email|unique:users,email',
        'password' => 'required|string|min:6',
        'role'     => 'required|in:student,employer',
    ], [
        'email.unique' => 'Email này đã được sử dụng.',
        'password.min' => 'Mật khẩu phải có ít nhất 6 ký tự.',
    ]);

    $user = User::create([
        'name'     => $validated['name'],
        'email'    => $validated['email'],
        'password' => Hash::make($validated['password']),
        'role'     => $validated['role'],
    ]);

    $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
        'message' => 'Đăng ký thành công!',
        'user'    => $user,
        'token'   => $token,
    ], 201);
});

// 7. Đăng nhập
Route::post('/auth/login', function (Request $request) {
    $request->validate([
        'email'    => 'required|email',
        'password' => 'required',
    ]);

    $user = User::where('email', $request->email)->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
        return response()->json([
            'message' => 'Email hoặc mật khẩu không chính xác.'
        ], 401);
    }

    $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
        'message' => 'Đăng nhập thành công!',
        'user'    => $user,
        'token'   => $token,
    ]);
});

// 8. Đăng xuất (yêu cầu gửi kèm token)
Route::middleware('auth:sanctum')->post('/auth/logout', function (Request $request) {
    $request->user()->currentAccessToken()->delete();
    return response()->json(['message' => 'Đã đăng xuất.']);
});
// 9. Admin lấy số liệu thống kê tổng quan
Route::get('/admin/stats', function () {
    return response()->json([
        'total_users'        => User::count(),
        'total_students'     => User::where('role', 'student')->count(),
        'total_employers'    => User::where('role', 'employer')->count(),
        'total_jobs'         => Job::count(),
        'pending_jobs'       => Job::where('status', 'pending')->count(),
        'total_applications' => Application::count(),
    ]);
});

// 10. Admin lấy toàn bộ danh sách tin tuyển dụng (cả chờ duyệt và đã duyệt)
Route::get('/admin/jobs', function () {
    return Job::with('company')->latest()->get();
});

// 11. Admin duyệt tin tuyển dụng
Route::patch('/admin/jobs/{id}/approve', function ($id) {
    $job = Job::findOrFail($id);
    $job->update(['status' => 'approved']);
    return response()->json(['message' => 'Đã duyệt tin tuyển dụng!']);
});

// 12. Admin xóa tin tuyển dụng vi phạm / hết hạn
Route::delete('/admin/jobs/{id}', function ($id) {
    $job = Job::findOrFail($id);
    $job->delete();
    return response()->json(['message' => 'Đã xóa tin tuyển dụng!']);
});