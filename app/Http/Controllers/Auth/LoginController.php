<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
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
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    protected function authenticated(Request $request, $user)
    {
        $deviceToken = trim((string) $request->input('device_token', ''));
        $userAgent = (string) $request->userAgent();
        $isMobileBrowser = (bool) preg_match('/Android|iPhone|iPad|iPod|Mobile/i', $userAgent);

        if ($deviceToken === '' || !empty($user->device_token)) {
            if ($deviceToken === '' && ! $isMobileBrowser) {
                return null;
            }
        }

        if ($deviceToken !== '' && empty($user->device_token)) {
            $tokenAlreadyAssigned = User::query()
                ->where('device_token', $deviceToken)
                ->where('id', '!=', $user->id)
                ->exists();

            if (! $tokenAlreadyAssigned) {
                $user->forceFill([
                    'device_token' => $deviceToken,
                ])->save();
            }
        }

        if ($deviceToken !== '' || $isMobileBrowser) {
            return redirect()->route('gps.index');
        }

        return null;
    }
}
