<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\RolePermission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PermissionController extends Controller
{
    public function index()
    {
        // All permissions grouped by role prefix
        $roles = ['kasir', 'pelanggan', 'dapur'];

        $active = [];
        $permsByRole = [];
        foreach ($roles as $role) {
            $active[$role]     = RolePermission::getFor($role);
            // Only show permissions belonging to this role (prefixed with role.)
            $permsByRole[$role] = Permission::where('name', 'like', $role . '.%')
                ->get()->groupBy('grup');
        }

        return view('admin.permission.index', compact('roles', 'active', 'permsByRole'));
    }

    public function toggle(Request $request)
    {
        Log::info('Toggle Request:', $request->all());

        $role = $request->input('role');
        $p_id = $request->input('permission_id');

        // 1. Validasi: Kirim JSON jika gagal
        if (!$p_id || !$role) {
            return response()->json([
                'success' => false, 
                'message' => 'Data tidak lengkap!'
            ], 400);
        }

        try {
            // 2. Logika Cek & Update
            $exists = RolePermission::where('role', $role)
                        ->where('permission_id', $p_id)
                        ->first();

            if ($exists) {
                $exists->delete();
                $msg = "Akses $role telah dicabut.";
                $status = 'removed';
            } else {
                $new = new RolePermission();
                $new->role = $role;
                $new->permission_id = $p_id;
                $new->save();
                $msg = "Akses $role telah diberikan.";
                $status = 'added';
            }

            // 3. PENTING: Kirim jawaban JSON agar JavaScript "Senang"
            return response()->json([
                'success' => true,
                'message' => $msg,
                'status' => $status
            ]);

        } catch (\Exception $e) {
            // Jika ada error database, kirim pesan errornya
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
}