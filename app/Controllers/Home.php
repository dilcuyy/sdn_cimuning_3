<?php

namespace App\Controllers;

use App\Models\BookModel;
use App\Models\BorrowModel;

class Home extends BaseController
{
    protected $bookModel;
    protected $borrowModel;

    public function __construct()
    {
        $this->bookModel = new BookModel();
        $this->borrowModel = new BorrowModel();
    }

    /**
     * Retrieve shared website settings (school name, contact info, footer data)
     */
    private function getCommonData(): array
    {
        $profile = [
            'school_name' => 'SDN CIMUNING III',
            'accreditation' => 'A (Unggul)',
            'accreditation_number' => 'Berakhir 28 April 2028',
            'phone' => '08179131887',
            'email' => 'sdncimuning3bekasi@gmail.com',
            'address' => 'Jln. Bawang RT 01/08 Kel. Cimuning',
            'facebook_url' => '#',
            'twitter_url' => '#',
            'instagram_url' => '#',
            'youtube_url' => '#'
        ];
        
        return [
            'profile' => $profile
        ];
    }

    /**
     * Landing page (Home)
     */
    public function index(): string
    {
        $data = $this->getCommonData();
        $data['title'] = 'Home';
        
        $data['hero'] = [
            'title' => 'Selamat Datang di SDN CIMUNING III',
            'subtitle' => 'Membentuk Generasi Cerdas, Berkarakter, dan Berakhlak Mulia',
            'bg_image' => 'assets/picture/carousel_bg.png',
            'cta1_text' => 'Pelajari Selengkapnya',
            'cta1_link' => '#tentang',
            'cta2_text' => 'Perpustakaan',
            'cta2_link' => '/perpustakaan'
        ];
        
        $data['about'] = [
            'title' => 'Pendidikan berkualitas sejak awal',
            'description_1' => 'SD Negeri Cimuning III merupakan lembaga pendidikan dasar yang berkomitmen memberikan pengalaman belajar terbaik bagi seluruh peserta didik.',
            'description_2' => 'Dengan lingkungan belajar yang ramah anak, fasilitas pembelajaran yang terus ditingkatkan, serta tenaga pendidik profesional, kami berupaya menghadirkan pendidikan yang relevan, menyenangkan, dan bermakna.',
            'image_path' => 'assets/picture/galeri_sekolah1.jpeg'
        ];
        
        $data['features'] = [
            ['id' => 1, 'title' => 'Kurikulum Merdeka & Modern', 'icon' => 'graduation-cap', 'description' => 'Menerapkan kurikulum nasional modern berbasis karakter.'],
            ['id' => 2, 'title' => 'Tenaga Pendidik Kompeten', 'icon' => 'users', 'description' => 'Guru tersertifikasi yang berpengalaman di bidangnya.'],
            ['id' => 3, 'title' => 'Fasilitas Pembelajaran Lengkap', 'icon' => 'school', 'description' => 'Sarana ruang kelas nyaman, laboratorium, dan e-perpustakaan.'],
            ['id' => 4, 'title' => 'Ekstrakurikuler Beragam', 'icon' => 'award', 'description' => 'Menyalurkan bakat siswa di bidang olahraga, seni, dan sains.']
        ];
        
        $data['vision'] = [
            'id' => 1,
            'content' => 'Terwujudnya sekolah yang religius, unggul dalam prestasi, berkarakter, dan ramah lingkungan.'
        ];
        
        $data['missions'] = [
            ['id' => 1, 'content' => 'Menanamkan nilai-nilai keagamaan melalui pembiasaan ibadah dan akhlak mulia.'],
            ['id' => 2, 'content' => 'Menyelenggarakan pembelajaran berkualitas untuk meningkatkan prestasi akademik dan non-akademik.'],
            ['id' => 3, 'content' => 'Mengembangkan karakter disiplin, mandiri, kreatif, dan peduli sesama.'],
            ['id' => 4, 'content' => 'Menciptakan lingkungan sekolah yang bersih, sehat, rindang, dan ramah anak.']
        ];
        
        $data['statistics'] = [
            ['id' => 1, 'value' => '850', 'label' => 'Siswa Aktif'],
            ['id' => 2, 'value' => '36', 'label' => 'Guru & Staff'],
            ['id' => 3, 'value' => '12', 'label' => 'Ruang Kelas'],
            ['id' => 4, 'value' => 'A (Unggul)', 'label' => 'Akreditasi']
        ];
        
        $data['books'] = $this->bookModel->findAll(8);
        
        $data['gallery'] = [
            ['id' => 1, 'title' => 'Ruang Administrasi & Karya', 'category' => 'Gedung', 'image_path' => 'assets/picture/galeri_sekolah1.jpeg'],
            ['id' => 2, 'title' => 'Perpustakaan Sekolah', 'category' => 'Gedung', 'image_path' => 'assets/picture/galeri_sekolah2.jpeg'],
            ['id' => 3, 'title' => 'Selasar & Koridor Kelas', 'category' => 'Gedung', 'image_path' => 'assets/picture/galeri_sekolah3.jpeg'],
            ['id' => 4, 'title' => 'Halaman Utama & Tiang Bendera', 'category' => 'Gedung', 'image_path' => 'assets/picture/galeri_sekolah4.jpeg'],
            ['id' => 5, 'title' => 'Gedung Ruang Kelas', 'category' => 'Gedung', 'image_path' => 'assets/picture/galeri_sekolah5.jpeg'],
            ['id' => 6, 'title' => 'Papan Nama SDN Cimuning III', 'category' => 'Gedung', 'image_path' => 'assets/picture/galeri_sekolah6.jpeg'],
            ['id' => 7, 'title' => 'Fasilitas & Lingkungan Sekolah', 'category' => 'Gedung', 'image_path' => 'assets/picture/galeri_sekolah7.jpeg'],
            ['id' => 8, 'title' => 'Taman & Area Sekolah', 'category' => 'Gedung', 'image_path' => 'assets/picture/galeri_sekolah8.jpeg']
        ];
        
        return view('pages/home', $data);
    }

    /**
     * Standalone About Us page
     */
    public function about(): string
    {
        $data = $this->getCommonData();
        $data['title'] = 'Tentang Kami';
        
        $data['about'] = [
            'title' => 'Pendidikan berkualitas sejak awal',
            'description_1' => 'SD Negeri Cimuning III merupakan lembaga pendidikan dasar yang berkomitmen memberikan pengalaman belajar terbaik bagi seluruh peserta didik.',
            'description_2' => 'Dengan lingkungan belajar yang ramah anak, fasilitas pembelajaran yang terus ditingkatkan, serta tenaga pendidik profesional, kami berupaya menghadirkan pendidikan yang relevan, menyenangkan, dan bermakna.',
            'image_path' => 'assets/picture/galeri_sekolah1.jpeg'
        ];
        $data['features'] = [
            ['id' => 1, 'title' => 'Kurikulum Merdeka & Modern', 'icon' => 'graduation-cap', 'description' => 'Menerapkan kurikulum nasional modern berbasis karakter.'],
            ['id' => 2, 'title' => 'Tenaga Pendidik Kompeten', 'icon' => 'users', 'description' => 'Guru tersertifikasi yang berpengalaman di bidangnya.'],
            ['id' => 3, 'title' => 'Fasilitas Pembelajaran Lengkap', 'icon' => 'school', 'description' => 'Sarana ruang kelas nyaman, laboratorium, dan e-perpustakaan.'],
            ['id' => 4, 'title' => 'Ekstrakurikuler Beragam', 'icon' => 'award', 'description' => 'Menyalurkan bakat siswa di bidang olahraga, seni, dan sains.']
        ];

        return view('pages/about', $data);
    }

    /**
     * Standalone Photo Gallery page
     */
    public function gallery(): string
    {
        $data = $this->getCommonData();
        $data['title'] = 'Galeri';
        
        $data['gallery'] = [
            ['id' => 1, 'title' => 'Ruang Administrasi & Karya', 'category' => 'Gedung', 'image_path' => 'assets/picture/galeri_sekolah1.jpeg'],
            ['id' => 2, 'title' => 'Perpustakaan Sekolah', 'category' => 'Gedung', 'image_path' => 'assets/picture/galeri_sekolah2.jpeg'],
            ['id' => 3, 'title' => 'Selasar & Koridor Kelas', 'category' => 'Gedung', 'image_path' => 'assets/picture/galeri_sekolah3.jpeg'],
            ['id' => 4, 'title' => 'Halaman Utama & Tiang Bendera', 'category' => 'Gedung', 'image_path' => 'assets/picture/galeri_sekolah4.jpeg'],
            ['id' => 5, 'title' => 'Gedung Ruang Kelas', 'category' => 'Gedung', 'image_path' => 'assets/picture/galeri_sekolah5.jpeg'],
            ['id' => 6, 'title' => 'Papan Nama SDN Cimuning III', 'category' => 'Gedung', 'image_path' => 'assets/picture/galeri_sekolah6.jpeg'],
            ['id' => 7, 'title' => 'Fasilitas & Lingkungan Sekolah', 'category' => 'Gedung', 'image_path' => 'assets/picture/galeri_sekolah7.jpeg'],
            ['id' => 8, 'title' => 'Taman & Area Sekolah', 'category' => 'Gedung', 'image_path' => 'assets/picture/galeri_sekolah8.jpeg']
        ];

        return view('pages/gallery', $data);
    }

    /**
     * Standalone Library page
     */
    public function library(): string
    {
        $data = $this->getCommonData();
        $data['title'] = 'Perpustakaan';
        
        $books = $this->bookModel->orderBy('id_book', 'DESC')->findAll();
        foreach ($books as &$book) {
            $borrowedCount = $this->borrowModel->where('id_book', $book['id_book'])
                                               ->whereIn('status', ['Borrowed', 'Lost'])
                                               ->countAllResults();
            $book['available_qty'] = max(0, (int)($book['qty'] ?? 1) - $borrowedCount);
        }
        $data['books'] = $books;

        return view('pages/library', $data);
    }

    /**
     * Action: Handle student borrowing request
     */
    public function borrowRequest()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/perpustakaan')->with('auth_error', 'Silakan masuk (login) terlebih dahulu untuk meminjam buku.')->with('auth_tab', 'siswa');
        }
        if ($session->get('role') !== 'user') {
            return redirect()->to('/perpustakaan')->with('error', 'Gagal meminjam: Admin tidak dapat meminjam buku.');
        }

        // Check if student is blacklisted
        $db = \Config\Database::connect();
        $user = $db->table('admins')->where('id_admin', $session->get('id'))->get()->getRowArray();
        if ($user && $user['is_blacklisted']) {
            return redirect()->to('/perpustakaan')->with('error', 'Gagal meminjam: Akun Anda sedang diblacklist karena keterlambatan pengembalian buku.');
        }

        $book_id = $this->request->getPost('book_id');
        $student_name = $session->get('name');
        $student_class = $session->get('class');
        $borrow_date = $this->request->getPost('borrow_date');
        $return_date = $this->request->getPost('return_date');

        // Protect and validate empty fields
        if (empty($book_id) || empty($borrow_date) || empty($return_date)) {
            return redirect()->back()->withInput()->with('error', 'Gagal meminjam: Semua bidang formulir (termasuk tanggal mulai pinjam dan batas kembali) wajib diisi.');
        }

        // Check if student already has 3 or more active borrowings (Pending or Borrowed status)
        $activeCount = $this->borrowModel->where('student_name', $student_name)
                                         ->whereIn('status', ['Pending', 'Borrowed'])
                                         ->countAllResults();

        if ($activeCount >= 3) {
            return redirect()->to('/perpustakaan')->with('error', 'Gagal meminjam: Anda telah mencapai batas maksimal peminjaman (3 buku).');
        }

        // Check if the book exists
        $book = $this->bookModel->find($book_id);
        if (!$book || (int)($book['qty'] ?? 1) <= 0) {
            return redirect()->to('/perpustakaan')->with('error', 'Gagal meminjam: Buku tidak ditemukan atau tidak tersedia.');
        }

        // Validate borrow_date is not in the past
        $today = date('Y-m-d');
        if ($borrow_date < $today) {
            return redirect()->back()->withInput()->with('error', 'Gagal meminjam: Tanggal mulai pinjam tidak boleh di masa lalu.');
        }

        // Validate borrow period (0 to 7 days)
        $borrow_time = strtotime($borrow_date);
        $return_time = strtotime($return_date);
        if ($borrow_time && $return_time) {
            $diff_seconds = $return_time - $borrow_time;
            $diff_days = round($diff_seconds / (60 * 60 * 24));
            if ($diff_days < 0 || $diff_days > 7) {
                return redirect()->back()->withInput()->with('error', 'Gagal meminjam: Durasi peminjaman harus antara 0 sampai 7 hari.');
            }
        }

        // Check date range availability considering priority
        if (!$this->borrowModel->checkBookAvailability($book_id, $borrow_date, $return_date)) {
            return redirect()->back()->withInput()->with('error', 'Gagal meminjam: Stok buku ini sudah habis dipesan atau dipinjam siswa lain pada rentang tanggal tersebut.');
        }

        // Insert as pending borrowing
        $this->borrowModel->insert([
            'id_book' => $book_id,
            'student_name' => $student_name,
            'student_class' => $student_class,
            'borrow_date' => $borrow_date,
            'return_date' => $return_date,
            'status' => 'Pending'
        ]);

        // Update book availability today
        $this->updateBookAvailability($book_id);

        return redirect()->to('/perpustakaan/peminjaman')->with('success', 'Permohonan peminjaman buku berhasil dikirim! Silakan hubungi petugas perpustakaan untuk persetujuan.');
    }

    /**
     * Standalone Book Borrowing Page
     */
    public function borrowPage($id)
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/perpustakaan')->with('auth_error', 'Silakan masuk (login) terlebih dahulu untuk meminjam buku.')->with('auth_tab', 'siswa');
        }
        if ($session->get('role') !== 'user') {
            return redirect()->to('/perpustakaan')->with('error', 'Gagal meminjam: Admin tidak dapat meminjam buku.');
        }

        // Check if student is blacklisted
        $db = \Config\Database::connect();
        $user = $db->table('admins')->where('id_admin', $session->get('id'))->get()->getRowArray();
        if ($user && $user['is_blacklisted']) {
            return redirect()->to('/perpustakaan')->with('error', 'Gagal meminjam: Akun Anda sedang diblacklist karena keterlambatan pengembalian buku.');
        }

        // Check if student already has 3 or more active borrowings (Pending or Borrowed status)
        $activeCount = $this->borrowModel->where('student_name', $session->get('name'))
                                         ->whereIn('status', ['Pending', 'Borrowed'])
                                         ->countAllResults();

        if ($activeCount >= 3) {
            return redirect()->to('/perpustakaan')->with('error', 'Gagal meminjam: Anda telah mencapai batas maksimal peminjaman (3 buku).');
        }

        $book = $this->bookModel->find($id);
        if (!$book || (int)($book['qty'] ?? 1) <= 0) {
            return redirect()->to('/perpustakaan')->with('error', 'Buku tidak ditemukan atau sedang tidak tersedia.');
        }

        $data = $this->getCommonData();
        $data['title'] = 'Peminjaman Buku';
        $data['book'] = $book;
        $data['book_code'] = 'B-' . str_pad($book['id_book'], 3, '0', STR_PAD_LEFT);

        return view('pages/borrow_page', $data);
    }

    /**
     * Student Active Loans / Borrowings Page
     */
    public function loans()
    {
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('role') !== 'user') {
            return redirect()->to('/perpustakaan');
        }

        // Auto check and sync blacklist
        $this->checkAndSyncBlacklist();

        $data = $this->getCommonData();
        $data['title'] = 'Peminjaman Saya';

        $raw_loans = $this->borrowModel->select('borrowings.*, books.title as book_title, books.author as book_author, books.cover_image as book_cover, books.price as book_price')
                                       ->join('books', 'books.id_book = borrowings.id_book')
                                       ->where('borrowings.student_name', $session->get('name'))
                                       ->orderBy('borrowings.id_borrowing', 'DESC')
                                       ->findAll();

        $processed_loans = [];
        $today = strtotime(date('Y-m-d'));

        foreach ($raw_loans as $loan) {
            $return_time = strtotime($loan['return_date']);
            $diff_seconds = $today - $return_time;
            $late_days = floor($diff_seconds / (60 * 60 * 24));
            
            $loan['late_days'] = 0;
            $loan['calculated_fine'] = 0;

            if ($loan['status'] === 'Borrowed') {
                if ($late_days > 0) {
                    $loan['late_days'] = $late_days;
                    if ($late_days <= 7) {
                        $loan['calculated_fine'] = 10000; // Flat fine Rp 10,000
                    } else {
                        $loan['status'] = 'Lost'; // Auto transition to Lost on display
                        $loan['calculated_fine'] = $loan['book_price'];
                    }
                }
            } elseif ($loan['status'] === 'Lost') {
                $loan['late_days'] = max(0, $late_days);
                $loan['calculated_fine'] = $loan['book_price'];
            } elseif ($loan['status'] === 'Returned') {
                // If already returned, use stored fine amount
                $loan['calculated_fine'] = $loan['fine_amount'];
            }

            $processed_loans[] = $loan;
        }

        $data['loans'] = $processed_loans;

        // Check if student is blacklisted
        $db = \Config\Database::connect();
        $user = $db->table('admins')->where('id_admin', $session->get('id'))->get()->getRowArray();
        $data['user_is_blacklisted'] = ($user && $user['is_blacklisted']) ? true : false;

        return view('pages/student_loans', $data);
    }

    /**
     * Action: Return Book directly from Student loans page
     */
    public function returnBook($id)
    {
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('role') !== 'user') {
            return redirect()->to('/perpustakaan');
        }

        $borrow = $this->borrowModel->find($id);
        if (!$borrow || $borrow['status'] === 'Returned') {
            return redirect()->back()->with('error', 'Transaksi peminjaman tidak ditemukan.');
        }

        // Calculate fine
        $book = $this->bookModel->find($borrow['id_book']);
        $book_price = $book ? $book['price'] : 0;
        
        $today = strtotime(date('Y-m-d'));
        $return_time = strtotime($borrow['return_date']);
        $diff_seconds = $today - $return_time;
        $late_days = floor($diff_seconds / (60 * 60 * 24));
        
        $fine = 0;
        if ($late_days > 0) {
            if ($late_days <= 7) {
                $fine = 10000; // Flat fine Rp 10,000
            } else {
                $fine = $book_price;
            }
        }

        // Update loan transaction
        $this->borrowModel->update($id, [
            'status' => ($late_days > 7) ? 'Lost' : 'Returned',
            'fine_amount' => $fine,
            'returned_date' => date('Y-m-d')
        ]);

        // Update book availability today
        $this->updateBookAvailability($borrow['id_book']);

        // Sync blacklist updates
        $this->checkAndSyncBlacklist();

        return redirect()->back()->with('success', 'Buku berhasil dikembalikan! ' . ($fine > 0 ? 'Denda sebesar Rp ' . number_format($fine, 0, ',', '.') . ' telah dicatat.' : ''));
    }

    /**
     * Action: Cancel pending borrowing request directly by student
     */
    public function cancelBorrow($id)
    {
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('role') !== 'user') {
            return redirect()->to('/perpustakaan');
        }

        $borrow = $this->borrowModel->find($id);
        if (!$borrow || $borrow['student_name'] !== $session->get('name')) {
            return redirect()->back()->with('error', 'Transaksi peminjaman tidak ditemukan.');
        }

        if ($borrow['status'] !== 'Pending') {
            return redirect()->back()->with('error', 'Hanya permintaan peminjaman yang berstatus Menunggu Persetujuan yang dapat dibatalkan.');
        }

        // Delete the pending borrow request
        $this->borrowModel->delete($id);

        // Update book availability today
        $this->updateBookAvailability($borrow['id_book']);

        return redirect()->back()->with('success', 'Permohonan peminjaman buku berhasil dibatalkan.');
    }

    /**
     * Action: Student voluntarily report book as lost or damaged
     */
    public function reportLost($id)
    {
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('role') !== 'user') {
            return redirect()->to('/perpustakaan');
        }

        $borrow = $this->borrowModel->find($id);
        if (!$borrow || $borrow['student_name'] !== $session->get('name')) {
            return redirect()->back()->with('error', 'Transaksi peminjaman tidak ditemukan.');
        }

        if ($borrow['status'] !== 'Borrowed') {
            return redirect()->back()->with('error', 'Permintaan tidak valid.');
        }

        $this->borrowModel->update($id, [
            'status' => 'Lost'
        ]);

        $this->checkAndSyncBlacklist();

        return redirect()->back()->with('success', 'Buku berhasil dilaporkan hilang/rusak. Silakan lakukan pembayaran ganti rugi.');
    }

    /**
     * Helper: Sync student blacklist status dynamically based on rules
     */
    private function checkAndSyncBlacklist()
    {
        $db = \Config\Database::connect();
        
        // 1. Fetch all active borrowings and transition > 7 days to Lost
        $activeBorrowed = $this->borrowModel->where('status', 'Borrowed')->findAll();
        $today = strtotime(date('Y-m-d'));
        foreach ($activeBorrowed as $borrow) {
            $return_time = strtotime($borrow['return_date']);
            $diff_seconds = $today - $return_time;
            $late_days = floor($diff_seconds / (60 * 60 * 24));
            
            if ($late_days > 7) {
                $this->borrowModel->update($borrow['id_borrowing'], ['status' => 'Lost']);
            }
        }
        
        // 2. Sync blacklist status for all students
        $students = $db->table('admins')->where('role', 'user')->get()->getResultArray();
        foreach ($students as $student) {
            // Unverified lost book or late > 7 days is considered blacklisted
            $unverifiedLost = $this->borrowModel->where('student_name', $student['name'])
                                                ->where('status', 'Lost')
                                                ->where('is_verified', 0)
                                                ->first();
            
            $is_blacklisted = ($unverifiedLost !== null) ? 1 : 0;
            
            if ($student['is_blacklisted'] != $is_blacklisted) {
                $db->table('admins')->where('id_admin', $student['id_admin'])->update(['is_blacklisted' => $is_blacklisted]);
            }
        }
    }

    /**
     * Action: Handle newsletter subscription (AJAX)
     */
    public function subscribe()
    {
        $email = $this->request->getPost('email');

        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Alamat email tidak valid.'
            ]);
        }

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Terima kasih! Email Anda (' . esc($email) . ') berhasil didaftarkan.'
        ]);
    }

    /**
     * Action: Student upload payment proof / plant photo proof
     */
    public function uploadProof($id)
    {
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('role') !== 'user') {
            return redirect()->to('/perpustakaan');
        }

        $borrow = $this->borrowModel->find($id);
        if (!$borrow || $borrow['student_name'] !== $session->get('name')) {
            return redirect()->back()->with('error', 'Transaksi tidak ditemukan.');
        }

        $file = $this->request->getFile('proof_image');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            // Validate file size and type
            if ($file->getSizeByUnit('mb') > 4) {
                return redirect()->back()->with('error', 'Ukuran gambar bukti terlalu besar (maksimal 4MB).');
            }
            if (!in_array($file->getMimeType(), ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'])) {
                return redirect()->back()->with('error', 'Format berkas bukti tidak valid (hanya JPEG, JPG, PNG, WEBP).');
            }

            $newName = $file->getRandomName();
            
            // Ensure directory exists
            $uploadPath = FCPATH . 'assets/uploads/proofs';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }
            
            $file->move($uploadPath, $newName);
            
            // Save filename path and set verification status
            $this->borrowModel->update($id, [
                'payment_proof' => 'assets/uploads/proofs/' . $newName,
                'is_verified' => 0
            ]);

            return redirect()->back()->with('success', 'Bukti berhasil diunggah! Menunggu verifikasi oleh petugas perpustakaan.');
        }

        return redirect()->back()->with('error', 'Gagal mengunggah gambar bukti. Pastikan gambar valid.');
    }

    /**
     * Helper: Synchronize book availability status based on current active borrowings
     */
    private function updateBookAvailability($bookId)
    {
        $book = $this->bookModel->find($bookId);
        if (!$book) return;
        
        $qty = isset($book['qty']) ? (int)$book['qty'] : 1;
        
        // Count how many copies are currently borrowed today
        $activeBorrowedCount = $this->borrowModel->where('id_book', $bookId)
                                                 ->whereIn('status', ['Borrowed', 'Lost'])
                                                 ->countAllResults();
                                                 
        $isAvailable = ($activeBorrowedCount < $qty) ? 1 : 0;
        $this->bookModel->update($bookId, ['is_available' => $isAvailable]);
    }
}
