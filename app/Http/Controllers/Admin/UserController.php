<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::paginate(10);
        return view('admin.users.index', ['users' => $users]);
    }
    public function delete($id)
    {
        $user = User::find($id);

        if (!$user) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Người dùng không tồn tại!');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Xóa người dùng thành công!');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.editForm', compact('user'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id, // không trùng email người khác
            'password' => 'nullable|min:6', // nếu muốn đổi password
        ]);

        $user = User::findOrFail($id);

        $user->name = $request->name;
        $user->email = $request->email;

        // chỉ cập nhật password nếu người dùng nhập vào
        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        $user->save();

        return redirect()->route('admin.users.index')
            ->with('success', 'Cập nhật người dùng thành công!');
    }
    public function create()
    {
        return view('admin.users.createFrom');
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6', // tạo user bắt buộc phải có password
        ]);

        // mã hoá mật khẩu
        $data['password'] = bcrypt($data['password']);

        // tạo user mới
        User::create($data);

        return redirect()->route('admin.users.index')
            ->with('success', 'Thêm người dùng thành công!');
    }
}
