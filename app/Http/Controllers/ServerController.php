<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ServerController extends Controller
{
    public function health()
    {
        try {
            DB::select('select 1');

            return response()->json(['status' => 'ok', 'server' => gethostname()]);
        } catch (\Throwable $e) {
            return response()->json(['status' => 'db_error', 'server' => gethostname()], 500);
        }
    }

    public function info(Request $request)
    {
        $info = [
            'Hostname server' => gethostname(),
            'IP server' => $_SERVER['SERVER_ADDR'] ?? '-',
            'IP klien (terlihat server)' => $request->ip(),
            'X-Forwarded-For' => $request->header('X-Forwarded-For', '-'),
            'PHP' => PHP_VERSION,
            'Laravel' => app()->version(),
            'Database host' => config('database.connections.'.config('database.default').'.host') ?? '-',
            'Session driver' => config('session.driver'),
        ];

        try {
            $info['Jumlah menu (dari DB)'] = Menu::count();
            $info['Jumlah pesanan (dari DB)'] = Order::count();
        } catch (\Throwable $e) {
            $info['Database'] = 'TIDAK TERHUBUNG: '.$e->getMessage();
        }

        return view('server-info', compact('info'));
    }
}
