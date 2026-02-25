<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
   public function index(Request $request)
   {
      $q = $request->q;

      $users = User::when($q, function($query) use ($q){
         $query->where('name','like',"%$q%")
               ->orWhere('email','like',"%$q%");
      })
      ->orderBy('id','desc')
      ->paginate(10)
      ->withQueryString();

      return view('admin.users.index', compact('users'));
   }

  public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'email'=>'required|email|unique:users',
            'password'=>'required|min:5',
            'role'=>'required'
        ]);

        User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password),
            'role'=>$request->role,
            'is_active'=>1
        ]);

        return redirect('/admin/users')
            ->with('success','User berhasil ditambahkan');
    }


      public function edit($id)
      {
         $user = User::findOrFail($id);
         return view('admin.users.edit', compact('user'));
      }

public function update($id, Request $request)
    {
        // 1. Validasi input agar data tetap aman
        $request->validate([
            'name'  => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'role'  => 'required',
            'password' => 'nullable|min:5', // Password opsional, tapi jika diisi minimal 5 karakter
        ]);

        // 2. Cari user yang akan diupdate
        $user = User::findOrFail($id);

        // 3. Siapkan data yang akan diupdate (Data Dasar)
        $data = [
            'name'  => $request->name,
            'email' => $request->email,
            'role'  => $request->role,
        ];

        // 4. Cek apakah password baru diisi di form
        if ($request->filled('password')) {
            // Jika diisi, masukkan password yang sudah di-hash ke dalam array data
            $data['password'] = Hash::make($request->password);
        }

        // 5. Eksekusi update sekali jalan
        $user->update($data);

        return redirect('/admin/users')
            ->with('success', 'User diperbarui');
    }

    public function resetPassword($id)
    {
        User::where('id',$id)->update([
            'password'=>Hash::make('123456')
        ]);

        return back()->with('success','Password direset: 123456');
    }

    public function toggle($id)
    {
        $u = User::findOrFail($id);
        $u->is_active = !$u->is_active;
        $u->save();
        return back();
    }

    public function delete($id)
    {
        User::destroy($id);
        return back();
    }
}
