<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class SeedPerpustakaan extends BaseCommand
{
    /**
     * The Command's Group
     *
     * @var string
     */
    protected $group = 'App';

    /**
     * The Command's Name
     *
     * @var string
     */
    protected $name = 'app:seed-perpustakaan';

    /**
     * The Command's Description
     *
     * @var string
     */
    protected $description = 'Seeds the database with diverse student users and borrowings';

    /**
     * The Command's Usage
     *
     * @var string
     */
    protected $usage = 'app:seed-perpustakaan';

    /**
     * The Command's Arguments
     *
     * @var array
     */
    protected $arguments = [];

    /**
     * The Command's Options
     *
     * @var array
     */
    protected $options = [];

    /**
     * Actually execute a command.
     *
     * @param array $params
     */
    public function run(array $params)
    {
        $db = \Config\Database::connect();

        $sql_users = "
        INSERT INTO `admins` (`email`, `password`, `name`, `class`, `role`, `is_blacklisted`, `created_at`, `updated_at`) VALUES
        ('budi@sdn.ac.id', '$2y$10\$UYT0QuxxeiyE3.pwU8YGXuXL7Ac6avYSf.7yDJGhPJCbfv7O2rxRm', 'Budi Santoso', '4-A', 'user', 0, NOW(), NOW()),
        ('siti@sdn.ac.id', '$2y$10\$UYT0QuxxeiyE3.pwU8YGXuXL7Ac6avYSf.7yDJGhPJCbfv7O2rxRm', 'Siti Aminah', '5-B', 'user', 0, NOW(), NOW()),
        ('rian@sdn.ac.id', '$2y$10\$UYT0QuxxeiyE3.pwU8YGXuXL7Ac6avYSf.7yDJGhPJCbfv7O2rxRm', 'Rian Hidayat', '6-A', 'user', 0, NOW(), NOW()),
        ('lani@sdn.ac.id', '$2y$10\$UYT0QuxxeiyE3.pwU8YGXuXL7Ac6avYSf.7yDJGhPJCbfv7O2rxRm', 'Lani Wijaya', '3-A', 'user', 0, NOW(), NOW()),
        ('dewi@sdn.ac.id', '$2y$10\$UYT0QuxxeiyE3.pwU8YGXuXL7Ac6avYSf.7yDJGhPJCbfv7O2rxRm', 'Dewi Sartika', '4-B', 'user', 0, NOW(), NOW()),
        ('adi@sdn.ac.id', '$2y$10\$UYT0QuxxeiyE3.pwU8YGXuXL7Ac6avYSf.7yDJGhPJCbfv7O2rxRm', 'Adi Saputra', '5-A', 'user', 0, NOW(), NOW()),
        ('fitri@sdn.ac.id', '$2y$10\$UYT0QuxxeiyE3.pwU8YGXuXL7Ac6avYSf.7yDJGhPJCbfv7O2rxRm', 'Fitriani', '6-B', 'user', 0, NOW(), NOW()),
        ('gani@sdn.ac.id', '$2y$10\$UYT0QuxxeiyE3.pwU8YGXuXL7Ac6avYSf.7yDJGhPJCbfv7O2rxRm', 'Gani Kusuma', '2-A', 'user', 0, NOW(), NOW()),
        ('hana@sdn.ac.id', '$2y$10\$UYT0QuxxeiyE3.pwU8YGXuXL7Ac6avYSf.7yDJGhPJCbfv7O2rxRm', 'Hana Maulida', '1-A', 'user', 0, NOW(), NOW()),
        ('joni@sdn.ac.id', '$2y$10\$UYT0QuxxeiyE3.pwU8YGXuXL7Ac6avYSf.7yDJGhPJCbfv7O2rxRm', 'Joni Iskandar', '3-B', 'user', 0, NOW(), NOW())
        ON DUPLICATE KEY UPDATE `name`=VALUES(`name`), `class`=VALUES(`class`), `role`=VALUES(`role`), `is_blacklisted`=VALUES(`is_blacklisted`);
        ";

        $sql_clear_borrowings = "DELETE FROM `borrowings` WHERE 1=1";
        $sql_reset_auto_inc = "ALTER TABLE `borrowings` AUTO_INCREMENT = 1;";

        $sql_borrowings = "
        INSERT INTO `borrowings` (`id_book`, `student_name`, `student_class`, `borrow_date`, `return_date`, `status`, `fine_amount`, `returned_date`, `payment_proof`, `is_verified`, `id_admin`, `created_at`, `updated_at`) VALUES
        -- Book 226: Si Anak Pintar (8 borrows)
        (226, 'Budi Santoso', '4-A', '2026-06-01', '2026-06-08', 'Returned', 0, '2026-06-07', NULL, 0, 1, NOW(), NOW()),
        (226, 'Siti Aminah', '5-B', '2026-06-02', '2026-06-09', 'Returned', 0, '2026-06-09', NULL, 0, 1, NOW(), NOW()),
        (226, 'Rian Hidayat', '6-A', '2026-06-05', '2026-06-12', 'Returned', 0, '2026-06-11', NULL, 0, 1, NOW(), NOW()),
        (226, 'Lani Wijaya', '3-A', '2026-06-10', '2026-06-17', 'Returned', 0, '2026-06-16', NULL, 0, 1, NOW(), NOW()),
        (226, 'Dewi Sartika', '4-B', '2026-06-12', '2026-06-19', 'Returned', 0, '2026-06-19', NULL, 0, 1, NOW(), NOW()),
        (226, 'Adi Saputra', '5-A', '2026-06-15', '2026-06-22', 'Returned', 0, '2026-06-21', NULL, 0, 1, NOW(), NOW()),
        (226, 'Fitriani', '6-B', '2026-06-20', '2026-06-27', 'Borrowed', 0, NULL, NULL, 0, NULL, NOW(), NOW()),
        (226, 'Joni Iskandar', '3-B', '2026-06-24', '2026-07-01', 'Pending', 0, NULL, NULL, 0, NULL, NOW(), NOW()),
        
        -- Book 221: Kamus Inggris - Indonesia (6 borrows)
        (221, 'Budi Santoso', '4-A', '2026-06-03', '2026-06-10', 'Returned', 0, '2026-06-10', NULL, 0, 1, NOW(), NOW()),
        (221, 'Rian Hidayat', '6-A', '2026-06-06', '2026-06-13', 'Returned', 0, '2026-06-12', NULL, 0, 1, NOW(), NOW()),
        (221, 'Adi Saputra', '5-A', '2026-06-10', '2026-06-17', 'Returned', 0, '2026-06-17', NULL, 0, 1, NOW(), NOW()),
        (221, 'Gani Kusuma', '2-A', '2026-06-14', '2026-06-21', 'Returned', 0, '2026-06-20', NULL, 0, 1, NOW(), NOW()),
        (221, 'Hana Maulida', '1-A', '2026-06-21', '2026-06-28', 'Borrowed', 0, NULL, NULL, 0, NULL, NOW(), NOW()),
        (221, 'Lani Wijaya', '3-A', '2026-06-24', '2026-07-01', 'Pending', 0, NULL, NULL, 0, NULL, NOW(), NOW()),
        
        -- Book 184: Kamuflase Menyelamatkanku (5 borrows)
        (184, 'Budi Santoso', '4-A', '2026-06-04', '2026-06-11', 'Returned', 0, '2026-06-11', NULL, 0, 1, NOW(), NOW()),
        (184, 'Siti Aminah', '5-B', '2026-06-08', '2026-06-15', 'Returned', 0, '2026-06-14', NULL, 0, 1, NOW(), NOW()),
        (184, 'Dewi Sartika', '4-B', '2026-06-12', '2026-06-19', 'Returned', 0, '2026-06-18', NULL, 0, 1, NOW(), NOW()),
        (184, 'Fitriani', '6-B', '2026-06-16', '2026-06-23', 'Returned', 0, '2026-06-22', NULL, 0, 1, NOW(), NOW()),
        (184, 'Rian Hidayat', '6-A', '2026-06-22', '2026-06-29', 'Borrowed', 0, NULL, NULL, 0, NULL, NOW(), NOW()),
        
        -- Book 179: Koding dan Kecerdasan Artifisial (KA) Kelas V (4 borrows)
        (179, 'Siti Aminah', '5-B', '2026-06-05', '2026-06-12', 'Returned', 0, '2026-06-11', NULL, 0, 1, NOW(), NOW()),
        (179, 'Adi Saputra', '5-A', '2026-06-10', '2026-06-17', 'Returned', 0, '2026-06-16', NULL, 0, 1, NOW(), NOW()),
        (179, 'Joni Iskandar', '3-B', '2026-06-15', '2026-06-22', 'Returned', 0, '2026-06-22', NULL, 0, 1, NOW(), NOW()),
        (179, 'Budi Santoso', '4-A', '2026-06-23', '2026-06-30', 'Borrowed', 0, NULL, NULL, 0, NULL, NOW(), NOW()),
        
        -- Book 223: Anak-Anak Minyak (3 borrows)
        (223, 'Rian Hidayat', '6-A', '2026-06-07', '2026-06-14', 'Returned', 0, '2026-06-14', NULL, 0, 1, NOW(), NOW()),
        (223, 'Fitriani', '6-B', '2026-06-14', '2026-06-21', 'Returned', 0, '2026-06-20', NULL, 0, 1, NOW(), NOW()),
        (223, 'Dewi Sartika', '4-B', '2026-06-22', '2026-06-29', 'Borrowed', 0, NULL, NULL, 0, NULL, NOW(), NOW()),
        
        -- Book 180: Koding dan Kecerdasan Artifisial (KA) Kelas VI (2 borrows)
        (180, 'Rian Hidayat', '6-A', '2026-06-08', '2026-06-15', 'Returned', 0, '2026-06-14', NULL, 0, 1, NOW(), NOW()),
        (180, 'Fitriani', '6-B', '2026-06-23', '2026-06-30', 'Borrowed', 0, NULL, NULL, 0, NULL, NOW(), NOW()),
        
        -- Book 1: E-Plus PAI & Budi Pekerti Kelas 1 (2 borrows)
        (1, 'Hana Maulida', '1-A', '2026-06-09', '2026-06-16', 'Returned', 0, '2026-06-15', NULL, 0, 1, NOW(), NOW()),
        (1, 'Gani Kusuma', '2-A', '2026-06-24', '2026-07-01', 'Borrowed', 0, NULL, NULL, 0, NULL, NOW(), NOW()),
        
        -- Book 206: Toby Si Arsitek (1 borrow)
        (206, 'Joni Iskandar', '3-B', '2026-06-10', '2026-06-17', 'Returned', 0, '2026-06-17', NULL, 0, 1, NOW(), NOW()),
        
        -- Book 168: E-Modulku Seni Rupa Kelas 4 B (1 borrow)
        (168, 'Dewi Sartika', '4-B', '2026-06-11', '2026-06-18', 'Returned', 0, '2026-06-17', NULL, 0, 1, NOW(), NOW()),
        
        -- Overdue active borrowing for Budi Santoso (15 days overdue -> will trigger blacklist on sync)
        (179, 'Budi Santoso', '4-A', '2026-06-01', '2026-06-09', 'Borrowed', 0, NULL, NULL, 0, NULL, NOW(), NOW()),
        
        -- Overdue active borrowing for Siti Aminah (45 days overdue -> will trigger Lost and blacklist on sync)
        (221, 'Siti Aminah', '5-B', '2026-05-01', '2026-05-10', 'Borrowed', 0, NULL, NULL, 0, NULL, NOW(), NOW())
        ";

        try {
            $db->query($sql_users);
            CLI::write('SUCCESS: Seeded student users successfully!', 'green');

            $db->query($sql_clear_borrowings);
            $db->query($sql_reset_auto_inc);
            $db->query($sql_borrowings);
            CLI::write('SUCCESS: Seeded borrowings successfully!', 'green');
        } catch (\Exception $e) {
            CLI::error('ERROR: ' . $e->getMessage());
        }
    }
}
