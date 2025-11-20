<?php


namespace App\Http\Controllers;
use Illuminate\Support\Facades\Hash;

use App\Models\User;
use Illuminate\Http\Request;
use function Laravel\Prompts\alert;

class loginController extends Controller
{
    public function showLoginForm(){
        return view("login");
    }


    public function matchData(Request $request){
        $request->validate([
            'username'=> 'required|string',
            'password'=> 'required|string',
        ]);
       
        //    // Check if user exists
        $user = User::where('name', $request->username)->first();

        if (!$user) {
            return back()->with('message', 'User not found!');

            
        }

        // Check password
        if ($request->password != $user->password){
            return back()->with('message', 'Incorrect password!');
        }

        // Login successful
        // You can use Laravel auth or just session
        session(['user_id' => $user->id, 'username' => $user->username]);

        return back()->with('message', 'Login successful! Welcome, ' , dd($user));

        
     




    }
}
