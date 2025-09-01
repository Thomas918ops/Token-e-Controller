<?php

namespace App\Http\Controllers;

use App\Http\Controllers;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return User::all();
    }

    /**
     * Store a newly created resource is storage.
     */

    public function store(Request $request){
        $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|string|min:6'
        ]);

        $user = User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>$request->password
        ]);
    }
    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $user = User::findOrFail($id);
        return response()->json($user);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
       $user = User::findOrFail($id);
       $request->validate([
        'name'=>'sometimes|required|string|max:255',
        'email'=>'sometimes|required|email|unique:users,email,' . $id,
        'password'=>'nullable|string|min:6'
       ]); 

       $user->name = $request->name ?? $user->name;
       $user->email = $request->email ?? user->email;

       if($request->filled('password')){
        $user->password = $request->password;
       }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete;
        return response()->json(['message' => 'usuario deletao com sucesso']);
    }

    public function profile(Request $request) {
        $token = $request->attributes->get("access_token");
        $user = User::find($token->tokenable_id);
        return response()->json(['message'=>'Acesso liberado', 'user'=>$user]);
    }
}
