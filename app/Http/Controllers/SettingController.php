<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class SettingController extends Controller
{
    public function index()
    {
        $settings = \App\Models\Setting::pluck('value', 'key')->toArray();
        return view('pages.setting.index', compact('settings'));
    }

    public function emailLogs()
    {
        $logs = \App\Models\EmailLog::latest()->paginate(10);
        return view('pages.setting.email_log', compact('logs'));
    }

    public function saveEmailSettings(Request $request)
    {
        $request->validate([
            'email_recipient' => 'required|email',
            'mail_host' => 'required',
            'mail_port' => 'required|numeric',
            'mail_username' => 'required',
            'mail_password' => 'required',
            'mail_encryption' => 'nullable|in:tls,ssl',
            'mail_from_address' => 'required|email',
            'mail_from_name' => 'required',
        ]);

        $keys = [
            'email_recipient', 'mail_host', 'mail_port', 
            'mail_username', 'mail_password', 'mail_encryption', 
            'mail_from_address', 'mail_from_name'
        ];

        foreach ($keys as $key) {
            \App\Models\Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $request->input($key)]
            );
        }

        // Clear config cache to ensure new settings are used if necessary
        // \Illuminate\Support\Facades\Artisan::call('config:clear');

        return redirect()->back()->withInfo('Pengaturan Email berhasil diperbarui!');
    }

    public function triggerEmail(Request $request)
    {
        $lowStockItems = \App\Models\Item::whereColumn('stok', '<=', 'min_stok')->get();
        if ($lowStockItems->count() == 0) {
            return redirect()->back()->withWarning('Tidak ada stok barang yang menipis saat ini.');
        }

        try {
            $this->sendLowStockEmail($lowStockItems);
            return redirect()->back()->withInfo('Berhasil memeriksa dan memicu pengiriman email untuk barang yang stoknya menipis!');
        } catch (\Exception $e) {
            return redirect()->back()->withWarning('Gagal mengirim email: ' . $e->getMessage());
        }
    }

    public function testEmail(Request $request)
    {
        $settings = \App\Models\Setting::pluck('value', 'key')->toArray();
        $recipient = $settings['email_recipient'] ?? env('MAIL_FROM_ADDRESS');

        if (empty($recipient)) {
            return redirect()->back()->withWarning('Email penerima belum diset. Silakan isi dan simpan pengaturan terlebih dahulu (di DB atau .env).');
        }

        // Dynamically override mail config
        config([
            'mail.mailers.smtp.host' => $settings['mail_host'] ?? env('MAIL_HOST', 'smtp.gmail.com'),
            'mail.mailers.smtp.port' => $settings['mail_port'] ?? env('MAIL_PORT', 465),
            'mail.mailers.smtp.encryption' => $settings['mail_encryption'] ?? env('MAIL_ENCRYPTION', 'ssl'),
            'mail.mailers.smtp.username' => $settings['mail_username'] ?? env('MAIL_USERNAME'),
            'mail.mailers.smtp.password' => $settings['mail_password'] ?? env('MAIL_PASSWORD'),
            'mail.from.address' => $settings['mail_from_address'] ?? env('MAIL_FROM_ADDRESS'),
            'mail.from.name' => $settings['mail_from_name'] ?? env('MAIL_FROM_NAME', config('app.name')),
        ]);

        try {
            \Illuminate\Support\Facades\Mail::to($recipient)
                ->send(new \App\Mail\TestMail());

            return redirect()->back()->withInfo('Email uji coba berhasil dikirim ke ' . $recipient);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Test SMTP Error: ' . $e->getMessage());
            return redirect()->back()->withWarning('SMTP Error: ' . $e->getMessage());
        }
    }

    public function sendLowStockEmail($items = null, $itemName = null)
    {
        $settings = \App\Models\Setting::pluck('value', 'key')->toArray();

        // Dynamically override mail config with DB settings or .env fallbacks
        config([
            'mail.mailers.smtp.host' => $settings['mail_host'] ?? env('MAIL_HOST', 'smtp.gmail.com'),
            'mail.mailers.smtp.port' => $settings['mail_port'] ?? env('MAIL_PORT', 465),
            'mail.mailers.smtp.encryption' => $settings['mail_encryption'] ?? env('MAIL_ENCRYPTION', 'ssl'),
            'mail.mailers.smtp.username' => $settings['mail_username'] ?? env('MAIL_USERNAME'),
            'mail.mailers.smtp.password' => $settings['mail_password'] ?? env('MAIL_PASSWORD'),
            'mail.from.address' => $settings['mail_from_address'] ?? env('MAIL_FROM_ADDRESS'),
            'mail.from.name' => $settings['mail_from_name'] ?? env('MAIL_FROM_NAME', config('app.name')),
        ]);

        $recipient = $settings['email_recipient'] ?? env('MAIL_FROM_ADDRESS');

        if (empty($recipient)) {
            \Illuminate\Support\Facades\Log::warning('Email tidak terkirim: Penerima tidak ditemukan.');
            return false;
        }

        try {
            \Illuminate\Support\Facades\Mail::to($recipient)
                ->send(new \App\Mail\LowStockNotificationMail($items, $itemName));

            \App\Models\EmailLog::create([
                'recipient_email' => $recipient,
                'subject' => 'Peringatan: Stok Barang Menipis',
                'message' => $itemName ? "Stok barang $itemName menipis." : "Beberapa stok barang menipis.",
                'status' => 'success',
            ]);
            
            return true;
        } catch (\Exception $e) {
            \App\Models\EmailLog::create([
                'recipient_email' => $recipient,
                'subject' => 'Peringatan: Stok Barang Menipis',
                'message' => $itemName ? "Stok barang $itemName menipis." : "Beberapa stok barang menipis.",
                'status' => 'failed',
                'error_message' => $e->getMessage()
            ]);
            
            \Illuminate\Support\Facades\Log::error('SMTP Error: ' . $e->getMessage());
            return false;
        }
    }

    public function uploadLogo(Request $request)
    {
        $request->validate([
            'logo' => 'required|image|mimes:jpeg,png,jpg,svg|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            $logoPath = public_path('img/logo');
            if(!\Illuminate\Support\Facades\File::isDirectory($logoPath)) {
                \Illuminate\Support\Facades\File::makeDirectory($logoPath, 0777, true, true);
            }

            $file = $request->file('logo');
            $file->move($logoPath, 'logo.png');

            return redirect()->back()->withInfo('Logo berhasil diperbarui!');
        }

        return redirect()->back()->withWarning('Input Logo tidak valid / tidak ditemukan.');
    }
}
