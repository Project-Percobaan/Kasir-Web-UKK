<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Exports\UserExport;
use Maatwebsite\Excel\Facades\Excel;

class UserController extends Controller
{
    public function index(Request $request)
{
    $query = User::query();

    // filter A-Z
    if ($request->sort == 'az') {
        $query->orderBy('name', 'asc');
    }

    // filter role
    if ($request->role) {
        $query->where('role', $request->role);
    }

    // filter tanggal
    if ($request->date) {
        $query->whereDate('created_at', $request->date);
    }

    // 🔥 pake pagination dari query
    $users = $query->paginate(5);

    return view('user', compact('users'));
}

    // public function store(Request $request)
    // {
    //     return User::create($request->all());
    // }

    public function show($id)
    {
        return User::findOrFail($id);
    }

   public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'email' => 'required|email|unique:users,email,' . $id,
            'name' => 'required',
            'role' => 'required|in:admin,kasir',
            'password' => 'nullable|min:5'
        ]);

        $data = [
            'email' => $request->email,
            'name' => $request->name,
            'role' => $request->role,
        ];

        
        if ($request->password) {
            $data['password'] = \Illuminate\Support\Facades\Hash::make($request->password);
        }

        $user->update($data);

        return redirect('/user')->with('success', 'User berhasil diupdate');
    }

   public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect('/user')->with('success', 'User berhasil dihapus');
    }

    public function create()
    {
        return view('create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:users,email',
            'name' => 'required',
            'role' => 'required|in:admin,kasir',
            'password' => 'required|min:5'
        ]);

        User::create([
            'email' => $request->email,
            'name' => $request->name,
            'role' => $request->role,
            'password' => Hash::make($request->password),
        ]);

        return redirect('/user')->with('success', 'User berhasil ditambahkan');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('edit_user', compact('user'));
    }

    public function export() 
{
    return Excel::download(new UserExport, 'data-user.xlsx');
}
}