<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DataPortabilityController extends Controller
{
    public function index()
    {
        return view('data-portability');
    }

    public function downloadJson()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        $filename = 'data_user' . '.json';
        $data = $user->toArray();

        return response()->streamDownload(function () use ($data) {
            echo json_encode($data, JSON_PRETTY_PRINT);
        }, $filename, [
            'Content-Type' => 'application/json',
        ]);
    }

    public function downloadCsv()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        $filename = 'data_user' . '.csv';
        // $filename = 'data_user_' . $user->id . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$filename}",
        ];

        $callback = function () use ($user) {
            $file = fopen('php://output', 'w');
            fputcsv($file, array_keys($user->toArray()));
            fputcsv($file, array_values($user->toArray()));
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}