<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aspirasi;
use App\Models\User;
use App\Models\Kategori;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $query = Aspirasi::query();

        // Filter tanggal
        if ($request->start_date && $request->end_date) {
            $query->whereBetween('created_at', [
                $request->start_date,
                $request->end_date
            ]);
        }

        return view('admin.dashboard', [
            'aspirasis' => $query->get(),
            'users' => User::all(),
            'kategoris' => Kategori::all(),
        ]);
    }
}
