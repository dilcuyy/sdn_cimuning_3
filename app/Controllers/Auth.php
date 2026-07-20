<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    /**
     * Action: Process Register
     */
    public function processRegister()
    {
        $name = $this->request->getPost('name');
        $class = $this->request->getPost('class');
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $role = $this->request->getPost('role');

        // Check if email already exists
        if ($this->userModel->where('email', $email)->first()) {
            return redirect()->back()->withInput()->with('auth_error', 'Email sudah terdaftar!')->with('auth_tab', 'register');
        }

        // Validate class format: e.g. 3-A, 10-MIPA-1, or digits-letters
        if (!preg_match('/^[0-9]+-[A-Za-z0-9\-]+$/', $class)) {
            return redirect()->back()->withInput()->with('auth_error', 'Format kelas tidak valid! Gunakan format seperti 3-A atau 5-B.')->with('auth_tab', 'register');
        }

        // Insert new user
        $this->userModel->insert([
            'name' => $name,
            'class' => strtoupper($class),
            'email' => $email,
            'password' => password_hash($password, PASSWORD_BCRYPT),
            'role' => $role,
            'is_blacklisted' => 0
        ]);

        return redirect()->back()->with('auth_success', 'Registrasi berhasil! Silakan masuk.')->with('auth_tab', 'siswa');
    }

    /**
     * Action: Process User Login
     */
    public function processLoginUser()
    {
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $this->userModel->where('email', $email)->where('role', 'user')->first();

        if (!$user || !password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('auth_error', 'Email atau Password salah!')->with('auth_tab', 'siswa');
        }

        // Set session
        session()->set([
            'id' => $user['id_admin'],
            'email' => $user['email'],
            'name' => $user['name'],
            'class' => $user['class'],
            'role' => $user['role'],
            'isLoggedIn' => true
        ]);

        return redirect()->back(); // Redirect back to the page they were on
    }

    /**
     * Action: Process Admin Login
     */
    public function processLoginAdmin()
    {
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $this->userModel->where('email', $email)->whereIn('role', ['admin', 'superadmin'])->first();

        if (!$user || !password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('auth_error', 'Email atau Password salah!')->with('auth_tab', 'admin');
        }

        // Set session
        session()->set([
            'id' => $user['id_admin'],
            'email' => $user['email'],
            'name' => $user['name'],
            'class' => $user['class'] ?? '',
            'role' => $user['role'],
            'isLoggedIn' => true
        ]);

        return redirect()->to('/admin');
    }

    /**
     * Action: Logout
     */
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }

    /**
     * Action: Process Forgot Password Request (AJAX)
     */
    public function forgotPassword()
    {
        $email = $this->request->getPost('email');
        if (empty($email)) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Email wajib diisi!']);
        }

        // Find user by email and make sure they are a student (role = user)
        $user = $this->userModel->where('email', $email)->first();
        if (!$user) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Email tidak terdaftar di sistem kami!']);
        }

        if ($user['role'] !== 'user') {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Layanan ini hanya untuk akun Siswa.']);
        }

        $resetModel = new \App\Models\PasswordResetModel();

        // Check if there is already a Pending request for this email
        $existing = $resetModel->where('email', $email)->where('status', 'Pending')->first();
        if ($existing) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Laporan lupa password Anda sebelumnya masih dalam antrean verifikasi Admin.']);
        }

        // Insert new request
        $resetModel->insert([
            'id_admin' => $user['id_admin'],
            'email' => $email,
            'status' => 'Pending'
        ]);

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Laporan lupa password berhasil dikirim ke Admin! Silakan hubungi petugas perpustakaan untuk memperbarui password Anda.'
        ]);
    }
}
