<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->intended(route('ad.dashboard'));
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        if (Auth::check()) {
            return redirect()->intended(route('ad.dashboard'));
        }

        $request->validate(
            [
                'username' => 'required',
                'password' => 'required',
            ],
            [
                'required' => ':attribute không được để trống',
            ],
            [
                'username' => 'Tên đăng nhập',
                'password' => 'Mật khẩu',
            ]
        );

        $user = User::where('username', $request->username)
            ->orWhere('email', $request->username)
            ->first();

        if (!$user) {
            return back()
                ->with('message', 'Tên đăng nhập không tồn tại trong hệ thống')
                ->withInput();
        }

        $check = Hash::check($request->password, $user->password);

        if (!$check) {
            return back()
                ->with('message', 'Mật khẩu không đúng')
                ->withInput();
        }

        $remember = $request->has('remember') ? true : false;
        Auth::login($user, $remember);

        return redirect()->intended(route('ad.dashboard'));
    }

    public function logout(Request $request)
    {
        $user = Auth::user();

        if ($user) {
            User::where('id', $user->id)->update([
                'remember_token' => null
            ]);
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('ad.login');
    }

    public function showForgot()
    {
        return view('admin.forgot');
    }

    public function forgot(Request $request)
    {
        $request->validate(
            [
                'email' => 'required|email',
            ],
            [
                'required' => ':attribute không được để trống',
                'email' => ':attribute không đúng định dạng',
            ],
            [
                'email' => 'Email',
            ]
        );

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()
                ->with('message', 'Email không tồn tại trong hệ thống')
                ->withInput();
        }

        $passrandom = Str::random(10);

        $user->update([
            'password' => Hash::make($passrandom)
        ]);

        $html = '
            <h2>Mật khẩu mới của bạn là: ' . $passrandom . '</h2>
            <p>Vui lòng đăng nhập lại và đổi mật khẩu sau khi đăng nhập.</p>
        ';

        Mail::html($html, function ($message) use ($request) {
            $message->to($request->email)
                ->subject('Đặt lại mật khẩu');
        });

        return back()->with('message', 'Đã gửi mật khẩu mới về email của bạn');
    }
    public function showChangePassword()
    {
        return view('admin.change-password');
    }

    public function changePassword(Request $request)
    {
        $request->validate(
            [
                'current_password' => [
                    'required',
                    'regex:/^(?=.*[A-Za-z])(?=.*\d).{6,}$/'
                ],
                'new_password' => [
                    'required',
                    'regex:/^(?=.*[A-Za-z])(?=.*\d).{6,}$/',
                    'confirmed',
                    'different:current_password'
                ],
            ],
            [
                'current_password.required' => 'Vui lòng nhập mật khẩu hiện tại',
                'current_password.regex' => 'Mật khẩu hiện tại phải có ít nhất 6 ký tự, gồm chữ và số',

                'new_password.required' => 'Vui lòng nhập mật khẩu mới',
                'new_password.regex' => 'Mật khẩu mới phải có ít nhất 6 ký tự, gồm chữ và số',
                'new_password.confirmed' => 'Xác nhận mật khẩu mới không khớp',
                'new_password.different' => 'Mật khẩu mới phải khác mật khẩu hiện tại',
            ]
        );

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Mật khẩu hiện tại không đúng');
        }

        User::where('id', $user->id)->update([
            'password' => Hash::make($request->new_password),
        ]);

        return back()->with('success', 'Đổi mật khẩu thành công');
    }
}
