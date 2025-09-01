<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;

class MembersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('registerorlogin.register');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'handle_name' => 'required|string|unique:members|max:20',
            'email' => 'required|string|email|max:55|unique:members',
            'password' => 'required|string|min:8',
        ]);

        $member = new Member();
        $member->handle_name = $validated['handle_name'];
        $member->email = $validated['email'];
        $member->password = $validated['password'];
        $member->save();

        return redirect('/login')->with('success', '登録が完了しました。ログインしてください。');
    }

    /**
     * Display the specified resource.
     */
    public function login(Request $request)
    {
        $user = Member::where('email', $request->email)->where('password', $request->password)->first();
        if(!$user){
            return redirect('/login')->with('error', 'メールアドレスまたはパスワードが間違っています。');
        }else{
            session(['user' => $user]);
        }
        return redirect()->route('boards.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
