<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    //protected $redirectTo = RouteServiceProvider::HOME;
    protected $redirectTo = 'ims';
    protected $username;
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->username = 'username';
    }
    public function username()
    {
        return $this->username;
    }
    
     /**
     * Called automatically after successful login.
     * Issues a Sanctum token and stores it in the session
     * so your JS can use it for API calls.
     */
    protected function authenticated(Request $request, $user)
    {
        // Delete old tokens to avoid buildup (optional but recommended)
        $user->tokens()->where('name', 'web-session-token')->delete();
        // Create a fresh Sanctum token
        $token = $user->createToken('web-session-token')->plainTextToken;
        // Store in session so your Blade views can pass it to JS
        session(['sanctum_token' => $token]);
    }
    
}
