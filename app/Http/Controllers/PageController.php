<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PageController extends Controller
{
    public function about(): View
    {
        return view('pages.about', ['store' => Setting::current()]);
    }

    public function contact(): View
    {
        return view('pages.contact', ['store' => Setting::current()]);
    }

    public function terms(): View
    {
        return view('pages.terms');
    }

    public function privacy(): View
    {
        return view('pages.privacy');
    }

    public function sendMessage(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:2000'],
        ], [], [
            'name' => 'nama lengkap',
            'email' => 'email',
            'subject' => 'subjek pesan',
            'message' => 'pesan',
        ]);

        // Pesan disimpan ringkas di log untuk ditindaklanjuti admin toko
        \Illuminate\Support\Facades\Log::info('Pesan kontak', $data);

        return back()->with('success', 'Terima kasih, pesan Anda telah kami terima. Tim kami akan menghubungi Anda.');
    }
}
