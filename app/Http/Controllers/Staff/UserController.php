<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $r)
    {
        $users = User::query()
            ->when($r->q, fn ($q, $s) => $q->where(fn ($w) => $w
                ->where('name', 'like', '%' . $s . '%')->orWhere('email', 'like', '%' . $s . '%')))
            ->when($r->role, fn ($q, $v) => $q->where('role', $v))
            ->orderBy('role')->orderBy('name')->paginate(10)->withQueryString();

        return view('staff.users.index', compact('users'));
    }

    public function create() { return view('staff.users.form', ['user' => new User(['role' => 'kasir', 'status' => 'aktif'])]); }

    public function store(UserRequest $r)
    {
        User::create($r->validated());

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user) { return view('staff.users.form', compact('user')); }

    public function update(UserRequest $r, User $user)
    {
        $data = $r->validated();
        if (empty($data['password'])) {
            unset($data['password']);
        }
        $user->update($data);

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun yang sedang dipakai.');
        }

        if ($user->orders()->exists() || Sale::where('cashier_id', $user->id)->exists()) {
            $user->update(['status' => 'nonaktif']);

            return back()->with('warning', 'Pengguna sudah punya riwayat, jadi hanya dinonaktifkan.');
        }

        $user->delete();

        return back()->with('success', 'Pengguna berhasil dihapus.');
    }
}
