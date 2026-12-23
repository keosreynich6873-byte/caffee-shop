<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    // កំណត់ Email និង Password សម្រាប់ Admin (អ្នកអាចប្តូរបានតាមចិត្ត)
    private string $adminEmail = 'admin@gmail.com';
    private string $adminPassword = '123456';

    public function showLogin()
    {
        if (session('is_admin')) {
            return redirect()->route('shop.orders');
        }

        return view('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (
            $credentials['email'] === $this->adminEmail &&
            $credentials['password'] === $this->adminPassword
        ) {
            $request->session()->regenerate();
            session(['is_admin' => true, 'admin_email' => $credentials['email']]);

            return redirect()->intended(route('shop.orders'))
                ->with('success', 'ស្វាគមន៍ Admin! ចូលប្រើប្រាស់បានជោគជ័យ។');
        }

        return back()->withInput()->withErrors([
            'email' => 'អ៊ីមែល ឬពាក្យសម្ងាត់មិនត្រឹមត្រូវទេ។',
        ]);
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('shop.index')->with('success', 'អ្នកបានចាកចេញពីប្រព័ន្ធ Admin រួចរាល់។');
    }
}