<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Buku;

class HomeController extends Controller
{
    public function index()
    {
        return view('student.home', [
            'recommendedBooks' => Buku::tersedia()->get()->toArray(),
            'homeCategories'   => [
                ['id' => 'JNS-007', 'nama' => 'Self Improvement', 'covers' => [
                    'https://placehold.co/60x90/000000/white?text=A',
                    'https://placehold.co/60x90/333333/white?text=B',
                    'https://placehold.co/60x90/555555/white?text=C',
                ]],
                ['id' => 'JNS-004', 'nama' => 'Design', 'covers' => [
                    'https://placehold.co/60x90/4a90d9/white?text=D',
                    'https://placehold.co/60x90/2c6fad/white?text=E',
                    'https://placehold.co/60x90/1a4f8a/white?text=F',
                ]],
                ['id' => 'JNS-003', 'nama' => 'Business', 'covers' => [
                    'https://placehold.co/60x90/1a1a1a/white?text=G',
                    'https://placehold.co/60x90/2d2d2d/white?text=H',
                    'https://placehold.co/60x90/404040/white?text=I',
                ]],
                ['id' => 'JNS-003', 'nama' => 'Money/Investing', 'covers' => [
                    'https://placehold.co/60x90/f5c518/333?text=J',
                    'https://placehold.co/60x90/d4a017/333?text=K',
                    'https://placehold.co/60x90/b8860b/white?text=L',
                ]],
                ['id' => 'JNS-005', 'nama' => 'Fiction', 'covers' => [
                    'https://placehold.co/60x90/cc0000/white?text=M',
                    'https://placehold.co/60x90/8b0000/white?text=N',
                    'https://placehold.co/60x90/6a0dad/white?text=O',
                ]],
            ],
        ]);
    }
}