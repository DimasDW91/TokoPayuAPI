<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Post;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // READ
    public function index()
    {
        $users = User::with('posts')->paginate(10);

        return view('users.index', compact('users'));
    }

    // FORM CREATE
    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $user = User::create([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        // contoh sekalian buat post
        Post::create([
            'user_id' => $user->id,
            'title'   => 'Post pertama',
            'content' => 'Isi konten'
        ]);

        return redirect('/users');
    }

    // DELETE
    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return back();
    }
}