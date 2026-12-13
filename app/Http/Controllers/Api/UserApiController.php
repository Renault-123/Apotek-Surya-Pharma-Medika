<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserApiController extends Controller
{
    private const FIELDS = ['id', 'name', 'email', 'username', 'role', 'status', 'phone', 'nik_masked', 'last_login_at'];

    public function index(Request $r)
    {
        $users = User::query()
            ->when($r->q, fn ($q, $s) => $q->where('name', 'like', '%' . $s . '%')->orWhere('email', 'like', '%' . $s . '%'))
            ->when($r->role, fn ($q, $v) => $q->where('role', $v))
            ->when($r->status, fn ($q, $v) => $q->where('status', $v))
            ->orderBy('id')->paginate(15)->withQueryString();

        $users->getCollection()->transform(fn ($u) => $u->only(self::FIELDS));

        return response()->json($users);
    }

    public function show(User $user)
    {
        return response()->json(['data' => $user->only(self::FIELDS)]);
    }
}
