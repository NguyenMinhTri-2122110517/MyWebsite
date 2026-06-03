<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }

        return view('client.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate(
            [
                'username' => 'required',
                'password' => 'required',
            ],
            [
                'required' => ':attribute không được để trống',
            ],
            [
                'username' => 'Email hoặc tên đăng nhập',
                'password' => 'Mật khẩu',
            ]
        );

        $user = User::where('username', $request->username)
            ->orWhere('email', $request->username)
            ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()
                ->with('error', 'Thông tin đăng nhập không chính xác')
                ->withInput();
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('home'))->with('success', 'Đăng nhập thành công');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }

        return view('client.auth.register');
    }

    public function register(Request $request)
    {
        $request->validate(
            [
                'fullname' => 'required|string|max:255',
                'username' => 'required|string|max:255|unique:users,username',
                'email' => 'required|email|max:255|unique:users,email',
                'password' => ['required', 'confirmed', 'regex:/^(?=.*[A-Za-z])(?=.*\d).{6,}$/'],
            ],
            [
                'required' => ':attribute không được để trống',
                'email' => ':attribute không đúng định dạng',
                'unique' => ':attribute đã tồn tại',
                'confirmed' => 'Xác nhận mật khẩu không khớp',
                'password.regex' => 'Mật khẩu phải có ít nhất 6 ký tự, gồm chữ và số',
            ],
            [
                'fullname' => 'Họ tên',
                'username' => 'Tên đăng nhập',
                'email' => 'Email',
                'password' => 'Mật khẩu',
            ]
        );

        $user = User::create([
            'fullname' => $request->fullname,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 0,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('client.login')->with('success', 'Đăng ký thành công. Vui lòng đăng nhập!');
    }

    public function showForgot()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }

        return view('client.auth.forgot');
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
                ->with('error', 'Email không tồn tại trong hệ thống')
                ->withInput();
        }

        $newPassword = Str::random(10);

        $user->update([
            'password' => Hash::make($newPassword),
        ]);

        Mail::html(
            '<h2>Mật khẩu mới của bạn là: ' . e($newPassword) . '</h2>
             <p>Vui lòng đăng nhập và đổi mật khẩu sau khi đăng nhập.</p>',
            function ($message) use ($request) {
                $message->to($request->email)->subject('Khôi phục mật khẩu');
            }
        );

        return back()->with('success', 'Đã gửi mật khẩu mới về email của bạn');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Đăng xuất thành công');
    }

    public function redirectToProvider(string $provider)
    {
        if (!in_array($provider, ['google', 'facebook'])) {
            abort(404);
        }

        if ($provider === 'facebook') {
            return Socialite::driver('facebook')
                ->setScopes(['public_profile'])
                ->redirect();
        }

        return Socialite::driver($provider)->redirect();
    }

    public function handleProviderCallback(Request $request, string $provider)
    {
        if (!in_array($provider, ['google', 'facebook'])) {
            abort(404);
        }

        try {
            $socialUser = Socialite::driver($provider)->stateless()->user();
        } catch (\Throwable $e) {
            return redirect()
                ->route('client.login')
                ->with('error', 'Không thể đăng nhập bằng ' . ucfirst($provider));
        }

        $email = $socialUser->getEmail();

        if ($provider === 'facebook' && !$email) {
            $email = 'facebook_' . $socialUser->getId() . '@facebook.local';
        }

        if ($provider === 'google' && !$email) {
            return redirect()
                ->route('client.login')
                ->with('error', 'Không lấy được email từ Google');
        }

        $providerIdColumn = $provider . '_id';

        $user = User::where($providerIdColumn, $socialUser->getId())
            ->orWhere('email', $email)
            ->first();

        if (!$user) {
            $user = User::create([
                'fullname' => $socialUser->getName() ?: $socialUser->getNickname() ?: 'Khách hàng',
                'username' => $this->makeUniqueUsername(
                    $email,
                    $provider,
                    $socialUser->getId()
                ),
                'email' => $email,
                'password' => Hash::make(Str::random(32)),
                'thumbnail' => $socialUser->getAvatar(),
                'role' => 0,
                $providerIdColumn => $socialUser->getId(),
            ]);
        } else {
            $user->update([
                $providerIdColumn => $socialUser->getId(),
                'thumbnail' => $user->thumbnail ?: $socialUser->getAvatar(),
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home')->with('success', 'Đăng nhập thành công');
    }

    private function makeUniqueUsername(?string $email, string $provider, string $providerId): string
    {
        $base = $email ? Str::before($email, '@') : $provider . '_' . $providerId;
        $base = Str::slug($base, '_') ?: $provider . '_' . $providerId;

        $username = $base;
        $i = 1;

        while (User::where('username', $username)->exists()) {
            $username = $base . '_' . $i++;
        }

        return $username;
    }
}
