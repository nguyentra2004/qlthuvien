<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $q = trim((string) request()->query('q', ''));
        $role = request()->query('role', 'all'); // all|admin|user
        $status = request()->query('status', 'all'); // all|active|disabled

        $totalUsers = User::query()->count();

        $totalUsersLastWeek = User::query()
            ->where('created_at', '<', Carbon::now()->subDays(7))
            ->count();

        $userGrowth = $totalUsers - $totalUsersLastWeek;
        $userGrowthPct = $totalUsersLastWeek > 0 ? round(($userGrowth / $totalUsersLastWeek) * 100, 1) : null;

        $activeUserIds = DB::table('sessions')
            ->whereNotNull('user_id')
            ->where('last_activity', '>=', Carbon::now()->subMinutes(15)->timestamp)
            ->distinct()
            ->pluck('user_id')
            ->map(fn ($id) => (int) $id)
            ->all();

        $activeNow = count($activeUserIds);

        $users = User::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%");
                });
            })
            ->when($role === 'admin', fn ($query) => $query->where('role', 'admin'))
            ->when($role === 'user', fn ($query) => $query->where(function ($w) {
                $w->whereNull('role')->orWhere('role', 'user');
            }))
            ->when($status === 'active', fn ($query) => $query->where('status', 'active'))
            ->when($status === 'disabled', fn ($query) => $query->where('status', 'disabled'))
            ->orderByDesc('id')
            ->paginate(4)
            ->withQueryString();

        $newThisWeek = User::query()
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->count();

        $pendingApproval = 0;

        $users->getCollection()->transform(function ($u) use ($activeUserIds) {
            $role = $u->role ?? 'user';
            $u->is_active = in_array($u->id, $activeUserIds, true);
            $u->role_badge_class = $role === 'admin'
                ? 'bg-secondary-container text-on-secondary-container'
                : 'bg-primary-container text-on-primary-container';
            $u->role_label = $role === 'admin' ? 'Quản trị' : 'Người dùng';

            $dbStatus = $u->status ?? 'active';
            $u->account_status_label = $dbStatus === 'disabled' ? 'Tạm khóa' : 'Hoạt động';
            $u->account_status_badge_class = $dbStatus === 'disabled'
                ? 'bg-error-container text-on-error-container'
                : 'bg-emerald-50 text-emerald-700';
            return $u;
        });

        $from = $users->total() ? (($users->currentPage() - 1) * $users->perPage() + 1) : 0;
        $to = $users->total() ? min($users->total(), $users->currentPage() * $users->perPage()) : 0;
        $showing = $users->total() ? min($users->total(), $users->perPage()) : 0;

        return view('users.index', compact(
            'users',
            'totalUsers',
            'userGrowth',
            'userGrowthPct',
            'activeNow',
            'newThisWeek',
            'pendingApproval',
            'from',
            'to',
            'showing',
            'q',
            'role',
            'status'
        ));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', 'in:admin,user'],
            'status' => ['required', 'in:active,disabled'],
            'password' => ['required', 'string', 'min:6', 'max:255', 'confirmed'],
        ], [
            'name.required' => 'Vui lòng nhập họ tên.',
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không đúng định dạng.',
            'email.unique' => 'Email đã tồn tại trong hệ thống.',
            'role.required' => 'Vui lòng chọn vai trò.',
            'role.in' => 'Vai trò không hợp lệ.',
            'status.required' => 'Vui lòng chọn trạng thái tài khoản.',
            'status.in' => 'Trạng thái tài khoản không hợp lệ.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
            'password.min' => 'Mật khẩu phải có ít nhất 6 ký tự.',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp.',
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'status' => $data['status'],
            'password' => Hash::make($data['password']),
        ]);

        return redirect()->route('users.index')->with('status', 'Đã thêm người dùng.');
    }

    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'role' => ['required', 'in:admin,user'],
            'status' => ['required', 'in:active,disabled'],
            'password' => ['nullable', 'string', 'min:6', 'max:255', 'confirmed'],
        ], [
            'name.required' => 'Vui lòng nhập họ tên.',
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không đúng định dạng.',
            'email.unique' => 'Email đã tồn tại trong hệ thống.',
            'role.required' => 'Vui lòng chọn vai trò.',
            'role.in' => 'Vai trò không hợp lệ.',
            'status.required' => 'Vui lòng chọn trạng thái tài khoản.',
            'status.in' => 'Trạng thái tài khoản không hợp lệ.',
            'password.min' => 'Mật khẩu phải có ít nhất 6 ký tự.',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp.',
        ]);

        $payload = [
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'status' => $data['status'],
        ];

        if (!empty($data['password'])) {
            $payload['password'] = Hash::make($data['password']);
        }

        $user->update($payload);

        return redirect()->route('users.index')->with('status', 'Đã cập nhật người dùng.');
    }

    public function destroy(string $id)
    {
        $user = User::findOrFail($id);

        // không cho tự xóa chính mình
        if ((int) $user->id === (int) auth()->id()) {
            return redirect()->route('users.index')->withErrors([
                'delete' => 'Bạn không thể xóa chính tài khoản đang đăng nhập.',
            ]);
        }

        try {
            $user->delete();
        } catch (QueryException $e) {
            return redirect()->route('users.index')->withErrors([
                'delete' => 'Không thể xóa người dùng vì đang có dữ liệu liên quan (phiếu mượn/ghi nhận...).',
            ]);
        }

        return redirect()->route('users.index')->with('status', 'Đã xóa người dùng.');
    }
}
