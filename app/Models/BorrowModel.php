<?php

namespace App\Models;

use CodeIgniter\Model;

class BorrowModel extends Model
{
    protected $table            = 'borrowings';
    protected $primaryKey       = 'id_borrowing';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'id_book', 'student_name', 'student_class', 'borrow_date', 'return_date', 'status', 'fine_amount', 'returned_date', 'id_admin', 'payment_proof', 'is_verified'
    ];

    /**
     * Get borrowings joined with book titles for the admin dashboard
     */
    public function getBorrowList()
    {
        return $this->select('borrowings.*, books.title as book_title, books.author as book_author, books.cover_image as book_cover, books.price as book_price')
                    ->join('books', 'books.id_book = borrowings.id_book')
                    ->orderBy('borrowings.id_borrowing', 'DESC')
                    ->findAll();
    }
    /**
     * Check if a book is available for a specific date range, considering priority
     */
    public function checkBookAvailability($bookId, $startDate, $endDate, $excludeBorrowId = null)
    {
        $bookModel = new \App\Models\BookModel();
        $book = $bookModel->find($bookId);
        if (!$book) {
            return false;
        }
        $qty = isset($book['qty']) ? (int)$book['qty'] : 1;

        // Fetch all active bookings (status Pending, Borrowed, Lost)
        $builder = $this->where('id_book', $bookId)
                        ->whereIn('status', ['Pending', 'Borrowed', 'Lost']);
        if ($excludeBorrowId) {
            $builder->where('id_borrowing !=', $excludeBorrowId);
        }
        $activeBorrowings = $builder->findAll();

        // Add the requested borrowing to the list
        $activeBorrowings[] = [
            'id_borrowing' => 999999, // temporary ID
            'status' => 'Pending',
            'borrow_date' => $startDate,
            'return_date' => $endDate
        ];

        // Sort: confirmed first, then by borrow_date ASC, then by id_borrowing ASC
        usort($activeBorrowings, function($a, $b) {
            $a_confirmed = ($a['status'] === 'Borrowed' || $a['status'] === 'Lost') ? 1 : 0;
            $b_confirmed = ($b['status'] === 'Borrowed' || $b['status'] === 'Lost') ? 1 : 0;
            
            if ($a_confirmed !== $b_confirmed) {
                return $b_confirmed - $a_confirmed;
            }
            
            if ($a['borrow_date'] !== $b['borrow_date']) {
                return strcmp($a['borrow_date'], $b['borrow_date']);
            }
            
            return $a['id_borrowing'] - $b['id_borrowing'];
        });

        // Find min and max dates in timeline
        $minDate = null;
        $maxDate = null;
        foreach ($activeBorrowings as $ab) {
            if ($minDate === null || $ab['borrow_date'] < $minDate) {
                $minDate = $ab['borrow_date'];
            }
            if ($maxDate === null || $ab['return_date'] > $maxDate) {
                $maxDate = $ab['return_date'];
            }
        }

        if (!$minDate || !$maxDate) {
            return true;
        }

        $timeline = [];
        foreach ($activeBorrowings as $ab) {
            $start = $ab['borrow_date'];
            $end = $ab['return_date'];
            
            $canAllocate = true;
            $current = strtotime($start);
            $endTime = strtotime($end);
            
            while ($current <= $endTime) {
                $dateStr = date('Y-m-d', $current);
                $allocatedToday = isset($timeline[$dateStr]) ? $timeline[$dateStr] : 0;
                if ($allocatedToday >= $qty) {
                    $canAllocate = false;
                    break;
                }
                $current = strtotime('+1 day', $current);
            }
            
            if ($canAllocate) {
                $current = strtotime($start);
                while ($current <= $endTime) {
                    $dateStr = date('Y-m-d', $current);
                    $timeline[$dateStr] = (isset($timeline[$dateStr]) ? $timeline[$dateStr] : 0) + 1;
                    $current = strtotime('+1 day', $current);
                }
            } else {
                if ($ab['id_borrowing'] === 999999) {
                    return false;
                }
            }
        }

        return true;
    }
}
