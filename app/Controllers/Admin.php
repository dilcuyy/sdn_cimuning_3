<?php

namespace App\Controllers;

use App\Models\BookModel;
use App\Models\BorrowModel;

class Admin extends BaseController
{
    protected $bookModel;
    protected $borrowModel;

    public function __construct()
    {
        // Gatekeeper: Redirect to admin login if not authenticated as admin/superadmin
        $session = session();
        if (!$session->get('isLoggedIn') || !in_array($session->get('role'), ['admin', 'superadmin'])) {
            header('Location: ' . base_url('login/admin'));
            exit;
        }

        $this->bookModel = new BookModel();
        $this->borrowModel = new BorrowModel();
    }


    /**
     * Retrieve settings and force isAdmin to true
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
            'profile' => $profile,
            'isAdmin' => true
        ];
    }

    /**
     * Admin Dashboard / Home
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
     * Admin Dedicated Dashboard & Analytics
     */
    public function dashboard(): string
    {
        $this->checkAndSyncBlacklist();

        $data = $this->getCommonData();
        $data['title'] = 'Panel Kontrol';

        $db = \Config\Database::connect();

        // 1. Total statistics
        $data['total_books'] = $this->bookModel->countAllResults();
        $data['total_students'] = $db->table('admins')->where('role', 'user')->countAllResults();
        
        $data['total_borrowed'] = $this->borrowModel->where('status', 'Borrowed')->countAllResults();
        
        // Late count (Borrowed and return_date < today)
        $todayStr = date('Y-m-d');
        $data['total_late'] = $this->borrowModel->where('status', 'Borrowed')
                                                ->where('return_date <', $todayStr)
                                                ->countAllResults();
                                                
        $data['total_lost'] = $this->borrowModel->where('status', 'Lost')->countAllResults();

        // 2. Top most borrowed books (Top 5)
        $data['top_borrowed'] = $this->borrowModel->select('borrowings.id_book, books.title as book_title, COUNT(borrowings.id_borrowing) as borrow_count')
                                                  ->join('books', 'books.id_book = borrowings.id_book')
                                                  ->groupBy(['borrowings.id_book', 'books.title'])
                                                  ->orderBy('borrow_count', 'DESC')
                                                  ->limit(5)
                                                  ->findAll();

        // 3. Status distribution
        $status_data = $db->table('borrowings')
                          ->select('status, COUNT(id_borrowing) as count')
                          ->groupBy('status')
                          ->get()
                          ->getResultArray();
                          
        $status_map = ['Pending' => 0, 'Borrowed' => 0, 'Lost' => 0, 'Returned' => 0];
        foreach ($status_data as $row) {
            $status_map[$row['status']] = (int)$row['count'];
        }
        $data['status_distribution'] = $status_map;



        // Fetch pending password resets
        $data['password_resets'] = $db->table('password_resets')
                                      ->select('password_resets.*, admins.name as student_name, admins.class as student_class')
                                      ->join('admins', 'admins.id_admin = password_resets.id_admin')
                                      ->where('password_resets.status', 'Pending')
                                      ->orderBy('password_resets.created_at', 'DESC')
                                      ->get()
                                      ->getResultArray();

        return view('pages/admin_dashboard', $data);
    }

    /**
     * Admin Tentang Kami
     */
    public function about(): string
    {
        $data = $this->getCommonData();
        $data['title'] = 'Tentang Kami';
        
        $data['about'] = [
            'title' => 'Pendidikan berkualitas sejak awal',
            'description_1' => 'SD Negeri Cimuning 3 merupakan lembaga pendidikan dasar yang berkomitmen memberikan pengalaman belajar terbaik bagi seluruh peserta didik.',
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
     * Admin Galeri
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
     * Admin Perpustakaan (Only displays Book Catalog and Add Book Form)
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
     * Admin Peminjaman (Handles Student Loan transactions, Blacklists, and upcoming returns)
     */
    public function peminjaman(): string
    {
        // Auto check and sync blacklist status
        $this->checkAndSyncBlacklist();

        $data = $this->getCommonData();
        $data['title'] = 'Peminjaman';
        
        $borrow_list = $this->borrowModel->getBorrowList();
        
        // Calculate late days and fines dynamically for display
        $processed_borrow_list = [];
        $today = strtotime(date('Y-m-d'));
        foreach ($borrow_list as $borrow) {
            $return_time = strtotime($borrow['return_date']);
            $diff_seconds = $today - $return_time;
            $late_days = floor($diff_seconds / (60 * 60 * 24));
            
            $borrow['late_days'] = 0;
            $borrow['calculated_fine'] = 0;

             if ($borrow['status'] === 'Borrowed') {
                if ($late_days > 0) {
                    $borrow['late_days'] = $late_days;
                    if ($late_days <= 7) {
                        $borrow['calculated_fine'] = 10000; // Flat fine Rp 10,000
                    } else {
                        $borrow['status'] = 'Lost'; // Auto transition to Lost on display
                        $borrow['calculated_fine'] = $borrow['book_price'];
                    }
                }
            } elseif ($borrow['status'] === 'Lost') {
                $borrow['late_days'] = max(0, $late_days);
                $borrow['calculated_fine'] = $borrow['book_price'];
            } elseif ($borrow['status'] === 'Returned') {
                $borrow['calculated_fine'] = $borrow['fine_amount'];
            }

            $processed_borrow_list[] = $borrow;
        }
        // Sort borrow list: Pending first, then Borrowed, then Lost, then Returned.
        // Within Pending and Borrowed, sort by borrow_date ASC (closest start date first).
        // Within others, sort by id DESC (newest first).
        usort($processed_borrow_list, function($a, $b) {
            $status_order = [
                'Pending' => 1,
                'Borrowed' => 2,
                'Lost' => 3,
                'Returned' => 4
            ];
            
            $order_a = $status_order[$a['status']] ?? 99;
            $order_b = $status_order[$b['status']] ?? 99;
            
            if ($order_a !== $order_b) {
                return $order_a - $order_b;
            }
            
            if ($a['status'] === 'Pending' || $a['status'] === 'Borrowed') {
                return strcmp($a['borrow_date'], $b['borrow_date']);
            }
            
            return $b['id_borrowing'] - $a['id_borrowing'];
        });
        
        $data['borrow_list'] = $processed_borrow_list;

        // Filter borrowings due in < 3 days (or overdue) with status 'Borrowed'
        $due_soon_list = [];
        foreach ($processed_borrow_list as $borrow) {
            if ($borrow['status'] === 'Borrowed') {
                $return_time = strtotime($borrow['return_date']);
                $diff_seconds = $return_time - $today;
                $diff_days = round($diff_seconds / (60 * 60 * 24));
                if ($diff_days < 3) {
                    $borrow['remaining_days'] = $diff_days;
                    $due_soon_list[] = $borrow;
                }
            }
        }
        $data['due_soon_list'] = $due_soon_list;

        // Fetch blacklist list from admins table
        $db = \Config\Database::connect();
        $data['blacklist_list'] = $db->table('admins')->where('is_blacklisted', 1)->get()->getResultArray();

        // Fetch top most borrowed books (Top 5) for dashboard chart
        $data['top_borrowed'] = $this->borrowModel->select('borrowings.id_book, books.title as book_title, COUNT(borrowings.id_borrowing) as borrow_count')
                                                  ->join('books', 'books.id_book = borrowings.id_book')
                                                  ->groupBy(['borrowings.id_book', 'books.title'])
                                                  ->orderBy('borrow_count', 'DESC')
                                                  ->limit(5)
                                                  ->findAll();

        return view('pages/admin_loans', $data);
    }

    /**
     * Admin Peminjaman Detail (dedicated detail page)
     */
    public function borrowDetail($id)
    {
        $borrow = $this->borrowModel->select('borrowings.*, books.title as book_title, books.author as book_author, books.cover_image as book_cover, books.price as book_price')
                                    ->join('books', 'books.id_book = borrowings.id_book')
                                    ->where('borrowings.id_borrowing', $id)
                                    ->first();
        if (!$borrow) {
            return redirect()->to('/admin/peminjaman')->with('error', 'Transaksi tidak ditemukan.');
        }

        $today = strtotime(date('Y-m-d'));
        $return_time = strtotime($borrow['return_date']);
        $diff_seconds = $today - $return_time;
        $late_days = floor($diff_seconds / (60 * 60 * 24));
        
        $borrow['late_days'] = 0;
        $borrow['calculated_fine'] = 0;

        if ($borrow['status'] === 'Borrowed') {
            if ($late_days > 0) {
                $borrow['late_days'] = $late_days;
                if ($late_days <= 7) {
                    $borrow['calculated_fine'] = 10000; // Flat fine Rp 10,000
                } else {
                    $borrow['status'] = 'Lost'; // Auto transition to Lost
                    $borrow['calculated_fine'] = $borrow['book_price'];
                }
            }
        } elseif ($borrow['status'] === 'Lost') {
            $borrow['late_days'] = max(0, $late_days);
            $borrow['calculated_fine'] = $borrow['book_price'];
        } elseif ($borrow['status'] === 'Returned') {
            $borrow['calculated_fine'] = $borrow['fine_amount'];
        }

        $processed_by = null;
        if (!empty($borrow['id_admin'])) {
            $db = \Config\Database::connect();
            $admin_user = $db->table('admins')->where('id_admin', $borrow['id_admin'])->get()->getRowArray();
            if ($admin_user) {
                $processed_by = $admin_user['name'];
            }
        }

        $data = $this->getCommonData();
        $data['title'] = 'Detail Peminjaman';
        $data['borrow'] = $borrow;
        $data['processed_by'] = $processed_by;

        return view('pages/admin_loan_detail', $data);
    }


    /**
     * Action: Add Book (with cover upload and price)
     */
    public function addBook()
    {
        $title = $this->request->getPost('title');
        $author = $this->request->getPost('author');
        $category = $this->request->getPost('category');
        $grade_class = $this->request->getPost('grade_class');
        $price = $this->request->getPost('price') ?: 0;
        $qty = $this->request->getPost('qty') ?: 1;
        
        $cover_image = 'assets/picture/book_back_to_school.png'; // Default book cover

        $file = $this->request->getFile('cover_image');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(FCPATH . 'assets/uploads', $newName);
            $cover_image = 'assets/uploads/' . $newName;
        }

        $this->bookModel->insert([
            'title' => $title,
            'author' => $author,
            'category' => $category,
            'grade_class' => $grade_class,
            'cover_image' => $cover_image,
            'price' => $price,
            'qty' => $qty,
            'is_available' => 1
        ]);

        return redirect()->to('/admin/perpustakaan')->with('success', 'Buku berhasil ditambahkan!');
    }

    /**
     * Action: Render Dedicated Book Edit Page
     */
    public function editBook($id)
    {
        $book = $this->bookModel->find($id);
        if (!$book) {
            return redirect()->to('/admin/perpustakaan')->with('error', 'Buku tidak ditemukan.');
        }

        $data = $this->getCommonData();
        $data['title'] = 'Edit Buku';
        $data['book'] = $book;

        return view('pages/admin_edit_book', $data);
    }

    /**
     * Action: Process Book Update (from edit book page)
     */
    public function updateBook($id)
    {
        $book = $this->bookModel->find($id);
        if (!$book) {
            return redirect()->to('/admin/perpustakaan')->with('error', 'Buku tidak ditemukan.');
        }

        $title = $this->request->getPost('title');
        $author = $this->request->getPost('author');
        $category = $this->request->getPost('category');
        $grade_class = $this->request->getPost('grade_class');
        $price = $this->request->getPost('price') ?: 0;
        $qty = $this->request->getPost('qty') ?: 1;
        
        $updateData = [
            'title' => $title,
            'author' => $author,
            'category' => $category,
            'grade_class' => $grade_class,
            'price' => $price,
            'qty' => $qty
        ];

        $file = $this->request->getFile('cover_image');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(FCPATH . 'assets/uploads', $newName);
            $updateData['cover_image'] = 'assets/uploads/' . $newName;
            
            // Optional: delete old custom cover image from folder if it exists
            if (!empty($book['cover_image']) && strpos($book['cover_image'], 'assets/picture/') === false && file_exists(FCPATH . $book['cover_image'])) {
                @unlink(FCPATH . $book['cover_image']);
            }
        }

        $this->bookModel->update($id, $updateData);

        return redirect()->to('/admin/perpustakaan')->with('success', 'Buku berhasil diperbarui!');
    }

    /**
     * Action: Delete Book
     */
    public function deleteBook($id)
    {
        $book = $this->bookModel->find($id);
        if (!$book) {
            return redirect()->to('/admin/perpustakaan')->with('error', 'Buku tidak ditemukan.');
        }

        // Prevent deletion if the book is currently borrowed or has pending loan requests
        $activeBorrow = $this->borrowModel->where('id_book', $id)
                                           ->whereIn('status', ['Borrowed', 'Pending', 'Lost'])
                                           ->first();
        if ($activeBorrow) {
            return redirect()->to('/admin/perpustakaan')->with('error', 'Buku tidak dapat dihapus karena sedang dalam transaksi peminjaman aktif.');
        }

        // Delete the custom uploaded cover image file if it exists
        if (!empty($book['cover_image']) && strpos($book['cover_image'], 'assets/picture/') === false && file_exists(FCPATH . $book['cover_image'])) {
            @unlink(FCPATH . $book['cover_image']);
        }

        $this->bookModel->delete($id);

        return redirect()->to('/admin/perpustakaan')->with('success', 'Buku berhasil dihapus!');
    }

    /**
     * Action: Record a new borrow transaction
     */
    public function addBorrow()
    {
        $book_id = $this->request->getPost('book_id');
        $student_name = $this->request->getPost('student_name');
        
        // Find student class dynamically from database admins table
        $db = \Config\Database::connect();
        $student = $db->table('admins')->where('name', $student_name)->get()->getRowArray();
        $student_class = $student ? ($student['class'] ?? 'Belum Diatur') : 'Umum';
        
        $borrow_date = date('Y-m-d');
        $return_date = $this->request->getPost('return_date') ?: null;
        $admin_id = session()->get('id');
        
        $this->borrowModel->insert([
            'id_book' => $book_id,
            'student_name' => $student_name,
            'student_class' => $student_class,
            'borrow_date' => $borrow_date,
            'return_date' => $return_date,
            'status' => 'Borrowed',
            'id_admin' => $admin_id
        ]);
        
        // Mark book as borrowed (not available)
        $this->bookModel->update($book_id, ['is_available' => 0]);
        
        return redirect()->to('/admin/perpustakaan')->with('success', 'Peminjaman berhasil dicatat!');
    }

    /**
     * Action: Update loan status (Approve, Returned, Pending)
     */
    public function updateBorrowStatus($id, $status)
    {
        $borrow = $this->borrowModel->find($id);
        if ($borrow) {
            $admin_id = session()->get('id');
            $updateData = [
                'status' => $status,
                'id_admin' => $admin_id
            ];

            if ($status === 'Returned') {
                $book = $this->bookModel->find($borrow['id_book']);
                $book_price = $book ? $book['price'] : 0;
                
                $today = strtotime(date('Y-m-d'));
                $return_time = strtotime($borrow['return_date']);
                $diff_seconds = $today - $return_time;
                $late_days = floor($diff_seconds / (60 * 60 * 24));
                
                $fine = 0;
                if ($late_days > 0) {
                    if ($late_days <= 7) {
                        $fine = $late_days * 10000;
                    } else {
                        $fine = $book_price;
                    }
                }

                $updateData['fine_amount'] = $fine;
                $updateData['returned_date'] = date('Y-m-d');
            } elseif ($status === 'Borrowed' && $borrow['status'] === 'Pending') {
                // Shift borrow window if start date is in the past
                $today_str = date('Y-m-d');
                if ($borrow['borrow_date'] < $today_str) {
                    $borrow_time = strtotime($borrow['borrow_date']);
                    $return_time = strtotime($borrow['return_date']);
                    $duration_days = 0;
                    if ($borrow_time && $return_time) {
                        $diff_seconds = $return_time - $borrow_time;
                        $duration_days = max(0, round($diff_seconds / (60 * 60 * 24)));
                    }
                    if ($duration_days == 0) {
                        $duration_days = 7; // default duration
                    }
                    $new_borrow_date = $today_str;
                    $new_return_date = date('Y-m-d', strtotime("+$duration_days days"));
                } else {
                    $new_borrow_date = $borrow['borrow_date'];
                    $new_return_date = $borrow['return_date'];
                }

                // Check conflict priority
                if (!$this->borrowModel->checkBookAvailability($borrow['id_book'], $new_borrow_date, $new_return_date, $id)) {
                    return redirect()->to('/admin/peminjaman')->with('error', 'Gagal menyetujui: Stok buku ini sudah habis dipesan atau dipinjam siswa lain pada rentang tanggal tersebut.');
                }

                $updateData['borrow_date'] = $new_borrow_date;
                $updateData['return_date'] = $new_return_date;
            }

            $this->borrowModel->update($id, $updateData);
            
            // Update book availability today
            $this->updateBookAvailability($borrow['id_book']);

            // Sync blacklist status
            $this->checkAndSyncBlacklist();

            // Auto clear blacklist if no other late items exist for this student
            $hasActiveLate = $this->borrowModel->where('student_name', $borrow['student_name'])
                                               ->where('status', 'Borrowed')
                                               ->where('return_date <', date('Y-m-d'))
                                               ->first();
            if (!$hasActiveLate) {
                $db = \Config\Database::connect();
                $db->table('admins')->where('name', $borrow['student_name'])->update(['is_blacklisted' => 0]);
            }
        }
        
        return redirect()->to('/admin/peminjaman')->with('success', 'Status peminjaman berhasil diperbarui!');
    }

    /**
     * Action: Clear blacklist on student account
     */
    public function clearBlacklist($id)
    {
        $db = \Config\Database::connect();
        $student = $db->table('admins')->where('id_admin', $id)->get()->getRowArray();
        
        if ($student) {
            $admin_id = session()->get('id');

            // Mark ALL active Lost loans (unverified) for this student as Returned + verified
            $lost_loans = $this->borrowModel->where('student_name', $student['name'])
                                           ->where('status', 'Lost')
                                           ->where('is_verified', 0)
                                           ->findAll();

            foreach ($lost_loans as $loan) {
                $book = $this->bookModel->find($loan['id_book']);
                $book_price = $book ? $book['price'] : 0;

                $today = strtotime(date('Y-m-d'));
                $return_time = strtotime($loan['return_date']);
                $diff_seconds = $today - $return_time;
                $late_days = floor($diff_seconds / (60 * 60 * 24));

                $fine = 0;
                if ($late_days > 0) {
                    $fine = ($late_days <= 7) ? 10000 : $book_price;
                }

                $this->borrowModel->update($loan['id_borrowing'], [
                    'status'        => 'Returned',
                    'fine_amount'   => $fine,
                    'returned_date' => date('Y-m-d'),
                    'is_verified'   => 1,
                    'id_admin'      => $admin_id
                ]);

                $this->updateBookAvailability($loan['id_book']);
            }

            // Also mark overdue Borrowed loans as Returned + verified
            $overdue_loans = $this->borrowModel->where('student_name', $student['name'])
                                               ->where('status', 'Borrowed')
                                               ->where('return_date <', date('Y-m-d'))
                                               ->findAll();

            foreach ($overdue_loans as $loan) {
                if (empty($loan['payment_proof'])) continue; // skip if no proof

                $book = $this->bookModel->find($loan['id_book']);
                $book_price = $book ? $book['price'] : 0;

                $today = strtotime(date('Y-m-d'));
                $return_time = strtotime($loan['return_date']);
                $late_days = floor(($today - $return_time) / (60 * 60 * 24));

                $fine = ($late_days > 0) ? (($late_days <= 7) ? 10000 : $book_price) : 0;

                $this->borrowModel->update($loan['id_borrowing'], [
                    'status'        => 'Returned',
                    'fine_amount'   => $fine,
                    'returned_date' => date('Y-m-d'),
                    'is_verified'   => 1,
                    'id_admin'      => $admin_id
                ]);

                $this->updateBookAvailability($loan['id_book']);
            }

            // Un-blacklist student — set permanently AFTER all loans resolved
            $db->table('admins')->where('id_admin', $id)->update(['is_blacklisted' => 0]);

            return redirect()->to('/admin/peminjaman')->with('success', 'Akun ' . esc($student['name']) . ' berhasil dipulihkan dari blacklist.');
        }

        return redirect()->to('/admin/peminjaman')->with('error', 'Akun siswa tidak ditemukan.');
    }

    /**
     * Action: Verify student payment proof for a borrowing transaction
     */
    public function verifyPayment($id)
    {
        $borrow = $this->borrowModel->find($id);
        if (!$borrow) {
            return redirect()->to('/admin/peminjaman')->with('error', 'Transaksi tidak ditemukan.');
        }

        if (empty($borrow['payment_proof'])) {
            return redirect()->to('/admin/peminjaman')->with('error', 'Siswa belum mengunggah bukti pembayaran.');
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
            $fine = ($late_days <= 7) ? 10000 : $book_price;
        }

        $admin_id = session()->get('id');
        $this->borrowModel->update($id, [
            'status' => 'Returned',
            'fine_amount' => $fine,
            'returned_date' => date('Y-m-d'),
            'is_verified' => 1,
            'id_admin' => $admin_id
        ]);

        // Update book availability today
        $this->updateBookAvailability($borrow['id_book']);

        // Sync blacklist status
        $this->checkAndSyncBlacklist();

        // Check if student still has any other active late loans
        $hasActiveLate = $this->borrowModel->where('student_name', $borrow['student_name'])
                                           ->where('status', 'Borrowed')
                                           ->where('return_date <', date('Y-m-d'))
                                           ->first();
        if (!$hasActiveLate) {
            $db = \Config\Database::connect();
            $db->table('admins')->where('name', $borrow['student_name'])->update(['is_blacklisted' => 0]);
        }

        return redirect()->to('/admin/peminjaman')->with('success', 'Bukti pembayaran siswa berhasil diverifikasi dan status diubah menjadi Kembali!');
    }

    /**
     * Action: Update text content dynamically (AJAX CMS - Secure whitelist)
     */
    public function updateContent()
    {
        $table = $this->request->getPost('table');
        $id = $this->request->getPost('id');
        $field = $this->request->getPost('field');
        $value = $this->request->getPost('value');

        // Whitelist tables and columns for security (Only allow books table)
        $allowed = [
            'books' => ['title', 'author', 'grade_class']
        ];

        if (!isset($allowed[$table]) || !in_array($field, $allowed[$table])) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Akses ditolak: kolom tidak diizinkan.']);
        }

        $db = \Config\Database::connect();
        $db->table($table)->where('id_book', $id)->update([$field => $value]);

        return $this->response->setJSON(['status' => 'success', 'message' => 'Konten berhasil diperbarui']);
    }

    /**
     * Action: Upload and update image path dynamically (AJAX CMS - Secure whitelist)
     */
    public function updateImage()
    {
        $table = $this->request->getPost('table');
        $id = $this->request->getPost('id');
        $field = $this->request->getPost('field');

        // Whitelist tables and columns for security (Only allow books table)
        $allowed = [
            'books' => ['cover_image']
        ];

        if (!isset($allowed[$table]) || !in_array($field, $allowed[$table])) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Akses ditolak: unggahan gambar tidak diizinkan.']);
        }

        $file = $this->request->getFile('image');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(FCPATH . 'assets/uploads', $newName);
            
            $db = \Config\Database::connect();
            
            // Save upload relative path
            $db->table($table)->where('id_book', $id)->update([$field => 'assets/uploads/' . $newName]);

            return $this->response->setJSON([
                'status' => 'success', 
                'message' => 'Gambar berhasil diperbarui',
                'path' => base_url('assets/uploads/' . $newName)
            ]);
        }

        return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal mengunggah berkas gambar.']);
    }

    /**
     * Action: Reset student password by admin (AJAX)
     */
    public function resetPassword()
    {
        $id_reset = $this->request->getPost('id_reset');
        $new_password = $this->request->getPost('password');

        if (empty($id_reset) || empty($new_password)) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Data tidak lengkap!']);
        }

        if (strlen($new_password) < 6) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Password minimal harus 6 karakter!']);
        }

        $resetModel = new \App\Models\PasswordResetModel();
        $request = $resetModel->find($id_reset);
        if (!$request) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Permintaan reset tidak ditemukan.']);
        }

        $userModel = new \App\Models\UserModel();
        $user = $userModel->find($request['id_admin']);
        if (!$user) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Akun siswa tidak ditemukan.']);
        }

        // Update password in admins table
        $userModel->update($request['id_admin'], [
            'password' => password_hash($new_password, PASSWORD_BCRYPT)
        ]);

        // Resolve request
        $resetModel->update($id_reset, [
            'status' => 'Resolved'
        ]);

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Password untuk siswa ' . esc($user['name']) . ' berhasil diubah.'
        ]);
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
            // A student is blacklisted if they have any Lost+unverified loan
            $unverifiedLost = $this->borrowModel->where('student_name', $student['name'])
                                                ->where('status', 'Lost')
                                                ->where('is_verified', 0)
                                                ->first();

            $should_be_blacklisted = ($unverifiedLost !== null) ? 1 : 0;

            // Only update if value actually changed (avoids unnecessary writes)
            if ((int)$student['is_blacklisted'] !== $should_be_blacklisted) {
                $db->table('admins')->where('id_admin', $student['id_admin'])->update(['is_blacklisted' => $should_be_blacklisted]);
            }
        }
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
