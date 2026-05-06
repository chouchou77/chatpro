<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use App\Http\Controllers\Controller;
use App\Mail\verifyEmail;
use App\Models\User;
use App\Models\Personal_access_token;
use Nette\Utils\Random;

class AuthController extends Controller
{
    public function register(Request $request){
        $request->validate([
            "fullname" => "required",
            "email" => "required|email",
            "password" => "required",
            "password_confirmation" => "required"
        ]);
        $code = random_int(100000, 999999);
        $user = User::create([
            "fullname" => $request->fullname,
            "email" => $request->email,
            "password" => $request->password,
            "password_confirmation" => $request->password_confirmation,
            "role_id" => 1,
            "code" => $code,
        ]);
        Mail::to($request->email)->send(new verifyEmail($request->email,$code));
        $token = $user->createToken('auth_token')->plainTextToken;
        $user->save();
        return response()->json([
            "message" => "success",
            "token" => $token,
        ]);
    }
    public function verifyEmail(Request $request){
        $code = $request->user()->code;
        $request->validate([
            "code" => "required"
        ]);
        if ($request->code == $code) {
            $user = User::find($request->user()->id);
            $user->email_verified_at = date("Y-m-d H:i:s");
            $user->code = null;
            $user->save();
            return response()->json([
                "message" => "success"
            ]);
        }else{
            return response()->json([
                "message" => "false"
            ]);
        }
    }
    public function verifyId(Request $request){
        $request->validate([
            "file" => "required|image"
        ]);
        $request->file("file")->store($request->user()->id,"private");
        User::find($request->user()->id)->update([
            "cart" => $request->file("file")->hashName(),
        ]);
        return response()->json([[
            "message" => "success"
        ]]);
    }
    public function login(Request $request){
        $request->validate([
            "email" => "required|email",
            "password" => "required"
        ]);
        $user = User::where('email', $request->email)->first();
        if(!$user){
            return response()->json([
                'message' =>  "There's no user with that email address.",
            ]);
        }
        if (!Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => "the password is wrong.",
            ]);
        }
        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json([
            'message' => "success",
            "user" => $user,
            'token' => $token,
        ]);
    }
    public function logout(Request $request){
        $id = $request->user()->id;
        $token = Personal_access_token::where("tokenable_id",$id);
        $token->delete();
        return response()->json([
            "message" => "success"
        ]);
    }
    public function me(Request $request){
        return response()->json([
            "user" => $request->user()
        ]);
    }
}
