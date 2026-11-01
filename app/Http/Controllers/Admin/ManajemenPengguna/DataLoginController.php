<?php

namespace App\Http\Controllers\Admin\ManajemenPengguna;

use App\Http\Controllers\Controller;
use App\Models\Admin\ManajemenPengguna\UserLogin;
use App\Models\User;
use App\Traits\HasNotification;
use App\Traits\AuthorizesMenuPermissions;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DataLoginController extends Controller
{
    use HasNotification, AuthorizesMenuPermissions;

    /**
     * Tampilkan data riwayat login dan daftar pengguna yang login hari ini.
     */
    public function index(Request $request)
    {
        $this->authorizeMenuPermission('read', 'manajemenpengguna/data-login');
        $period = $request->input('period', 'all');
        $userId = $request->input('user_id');
        $searchTerm = $request->input('search');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $presenceStatus = $request->input('presence_status', 'all');

        // 1. Ringkasan Statistik Utama
        $stats = [
            'total_today' => UserLogin::today()->count(),
            'unique_users_today' => UserLogin::today()->distinct('user_id')->count('user_id'),
            'points_today' => UserLogin::today()->where('points_awarded', 1)->count(),
            'total_all_time' => UserLogin::count(),
            'online_now' => User::getOnlineUsersCount(),
        ];

        // 2. Data Pengguna yang Login Hari Ini (Tab 1)
        $todayLogins = UserLogin::with(['user.roles'])
            ->today()
            ->orderBy('login_at', 'desc')
            ->get();

        $todayUsers = $todayLogins->groupBy('user_id')->map(function ($logins) {
            $user = $logins->first()->user;
            $latest = $logins->first();
            $first = $logins->last();
            $pointsEarnedToday = $logins->where('points_awarded', 1)->count();
            $isOnline = $user ? $user->is_online : false;
            $lastSeenHuman = $user ? $user->last_seen_human : 'Offline';

            return (object) [
                'user' => $user,
                'is_online' => $isOnline,
                'last_seen_human' => $lastSeenHuman,
                'total_sessions_today' => $logins->count(),
                'points_earned_today' => $pointsEarnedToday,
                'first_login_today' => $first->login_at,
                'last_login_today' => $latest->login_at,
                'latest_ip' => $latest->ip_address,
                'latest_browser' => $latest->browser,
                'latest_platform' => $latest->platform,
                'latest_device_type' => $latest->device_type,
                'latest_latitude' => $latest->latitude,
                'latest_longitude' => $latest->longitude,
                'latest_map_url' => $latest->map_url,
                'latest_login_id' => $latest->id,
            ];
        })->values();

        // Filter presence status untuk Tab 1 jika dipilih
        if ($presenceStatus === 'online') {
            $todayUsers = $todayUsers->where('is_online', true)->values();
        } elseif ($presenceStatus === 'offline') {
            $todayUsers = $todayUsers->where('is_online', false)->values();
        }

        // 3. Query Riwayat Login Lengkap (Tab 2) dengan Filter Dinamis
        $query = UserLogin::with(['user.roles'])->orderBy('login_at', 'desc');

        if ($period === 'today') {
            $query->today();
        } elseif ($period === 'last7') {
            $query->last7Days();
        } elseif ($period === 'this_month') {
            $query->thisMonth();
        } elseif ($period === 'custom' && $startDate && $endDate) {
            $query->whereBetween('login_at', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay(),
            ]);
        }

        if (!empty($userId)) {
            $query->where('user_id', $userId);
        }

        if (!empty($searchTerm)) {
            $query->search($searchTerm);
        }

        $allLogins = $query->paginate(25)->withQueryString();

        // 4. Daftar user untuk dropdown filter
        $usersList = User::select('id', 'name', 'email')->orderBy('name')->get();

        return view('admin.manajemenpengguna.data_login', compact(
            'stats',
            'todayUsers',
            'allLogins',
            'usersList',
            'period',
            'userId',
            'searchTerm',
            'startDate',
            'endDate',
            'presenceStatus'
        ));
    }

    /**
     * Ambil data detail riwayat login tunggal (JSON untuk modal).
     */
    public function show($id)
    {
        $this->authorizeMenuPermission('read', 'manajemenpengguna/data-login');
        $login = UserLogin::with(['user.roles'])->findOrFail($id);
        $user = $login->user;

        return response()->json([
            'status' => 'success',
            'data' => [
                'id' => $login->id,
                'user_name' => $user?->name ?? 'User Terhapus',
                'user_email' => $user?->email ?? '-',
                'user_avatar' => $user?->avatar_url ?? asset('assets/images/users/user-default.jpg'),
                'user_role' => $user?->role_name ?? 'User',
                'is_online' => $user?->is_online ?? false,
                'last_seen_human' => $user?->last_seen_human ?? '-',
                'online_status_badge' => $user?->online_status_badge ?? '',
                'ip_address' => $login->ip_address ?? '-',
                'browser' => $login->browser ?? 'Unknown',
                'platform' => $login->platform ?? 'Unknown',
                'device_type' => $login->device_type ?? 'Desktop',
                'user_agent' => $login->user_agent ?? '-',
                'latitude' => $login->latitude,
                'longitude' => $login->longitude,
                'map_url' => $login->map_url,
                'osm_embed_url' => $login->osm_embed_url,
                'points_awarded' => $login->points_awarded,
                'login_at' => $login->login_at ? $login->login_at->translatedFormat('d F Y, H:i:s') . ' WIB' : '-',
                'created_at_human' => $login->login_at ? $login->login_at->diffForHumans() : '-',
            ],
        ]);
    }

    /**
     * Hapus satu baris riwayat login.
     */
    public function destroy($id)
    {
        $this->authorizeMenuPermission('delete', 'manajemenpengguna/data-login');
        $login = UserLogin::findOrFail($id);
        $userName = $login->user?->name ?? 'Pengguna';
        $loginTime = $login->login_at?->format('d/m/Y H:i') ?? '';

        $login->delete();

        $this->notifySuccess("Riwayat login {$userName} ({$loginTime}) berhasil dihapus.");

        return redirect()->route('admin.manajemenpengguna.data-login.index');
    }

    /**
     * Bersihkan riwayat login lama (opsional pemeliharaan data).
     */
    public function clearOldLogs(Request $request)
    {
        $this->authorizeMenuPermission('delete', 'manajemenpengguna/data-login');
        $days = (int) $request->input('days', 90);
        if ($days < 7) {
            $days = 7;
        }

        $cutoffDate = Carbon::now()->subDays($days)->startOfDay();
        $deletedCount = UserLogin::where('login_at', '<', $cutoffDate)->delete();

        $this->notifySuccess("Berhasil membersihkan {$deletedCount} data riwayat login yang lebih dari {$days} hari lalu.");

        return redirect()->route('admin.manajemenpengguna.data-login.index');
    }
}
