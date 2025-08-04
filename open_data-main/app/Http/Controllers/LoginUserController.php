<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginUserController extends Controller
{
    public function login(){
        return view ('login.login', [
            "title" => "Login"]);
    }
    public function proseslogin (Request $request){
        if(Auth::attempt($request->only('username','password'))){
            switch (Auth::user()->role_id) {
                case 1:
                    return redirect('admin/dashboard');
                    break;

                case 2:
                    return redirect('walidata/dashboard');
                    break;

                case 3:
                    return redirect('produsen-data/dashboard');
                    break;
                
                default:
                    echo "Tim Hore";
                    break;
            }
            // return redirect('/dashboard');
        }
        return view ('login.loginfailed', [
            "title" => "Login"]);
    }
    public function loginakses(){
        return view ('login.loginakses', [
            "title" => "Login"]);
    }
    public function logout(Request $request){
        Auth::logout();
 
        request()->session()->invalidate();
     
        request()->session()->regenerateToken();
     
        return redirect('/login');

    }
    public function registration(){
        return view('login.adduser', [
            "title" => "Registrasi"
        ]);
    }
    public function insertdata(Request $request) {
        $this->validate($request, [
            'password' => 'required|min:3',
            'email' => 'required|unique:users,email',
            'username' => 'required|unique:users,username',
            'notelp' => 'required|min:10|max:13',
        ]);
        

        $data = User::create([
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'email' => $request->email,
            'username'=>$request->username,
            'password' => bcrypt($request->password),
            'notelp' => $request->notelp,
        ]);
    
        return view('login.registrationsuccess', [
            "title" => "Registrasi Berhasil"
        ]);

    }
    public function registrationsuccess(){
        return view('login.registrationsuccess', [
            "title" => "Registrasi Berhasil"
        ]);  
    }
}
