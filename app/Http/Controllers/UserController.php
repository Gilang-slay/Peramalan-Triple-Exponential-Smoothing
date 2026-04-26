<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use RealRashid\SweetAlert\Facades\Alert;

class UserController extends Controller
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function index()
    {
        $users = $this->userService->getAllUsers();
        return view('user', compact('users'));
    }

    public function store(UserRequest $request)
    {
        $this->userService->createUser([
            'email' => $request->email,
            'nama' => $request->nama,
            'no_hp' => $request->no_hp,
            'username' => $request->username,
            'password' => $request->password,
            'role' => $request->role,
        ]);

        Alert::success('Berhasil', 'User berhasil ditambahkan');
        return back();
    }

    public function show($id)
    {
        $user = $this->userService->getUserById($id);
        return response()->json($user);
    }

    public function update(UserRequest $request, $id)
    {
        $data = [
            'email' => $request->email,
            'nama' => $request->nama,
            'no_hp' => $request->no_hp,
            'username' => $request->username,
            'role' => $request->role,
        ];

        if ($request->password) {
            $data['password'] = $request->password;
        }

        $this->userService->updateUser($id, $data);

        Alert::success('Berhasil', 'User berhasil diubah');
        return back();
    }

    public function destroy($id)
    {
        $this->userService->deleteUser($id);

        Alert::success('Berhasil', 'User berhasil dihapus');
        return back();
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $validation = $this->userService->validateLogin($request->username, $request->password);

        Log::info('Login attempt', [
            'username' => $request->username,
            'success' => $validation['success'],
            'error' => $validation['error'],
            'user_status' => $validation['user'] ? $validation['user']->status : null,
        ]);

        if ($validation['success']) {
            $user = $validation['user'];
            if ($user->status == 1 || $user->status === true) {
                $request->session()->regenerate();
                Auth::login($user);

                Alert::success('Login Berhasil', 'Selamat Datang');
                return redirect()->route('dashboard');
            } else {
                Alert::error('Login Gagal', 'User belum diaktifkan, silakan hubungi developer');
                return back();
            }
        } else {
            Alert::error('Gagal', $validation['error']);
            return redirect()->route('login');
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        Alert::success('Sukses', 'Logout berhasil');
        return to_route('login');
    }

    public function register(UserRequest $request)
    {
        $this->userService->createUser([
            'email' => $request->email,
            'nama' => $request->nama,
            'jabatan' => $request->jabatan,
            'no_hp' => $request->no_hp,
            'username' => $request->username,
            'password' => $request->password,
            'status' => 1,
        ]);

        Alert::success('Berhasil', 'User berhasil ditambahkan, silakan login');
        return back();
    }

    public function status($id)
    {
        $this->userService->toggleUserStatus($id);

        Alert::success('Berhasil', 'Status berhasil diubah');
        return back();
    }
}
