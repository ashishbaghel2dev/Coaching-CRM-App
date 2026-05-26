<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class MailSettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.mail-settings.edit', [
            'settings' => [
                'MAIL_MAILER' => env('MAIL_MAILER', 'log'),
                'MAIL_SCHEME' => env('MAIL_SCHEME', ''),
                'MAIL_HOST' => env('MAIL_HOST', ''),
                'MAIL_PORT' => env('MAIL_PORT', ''),
                'MAIL_USERNAME' => env('MAIL_USERNAME', ''),
                'MAIL_FROM_ADDRESS' => env('MAIL_FROM_ADDRESS', ''),
                'MAIL_FROM_NAME' => env('MAIL_FROM_NAME', ''),
                'MAIL_ENCRYPTION' => env('MAIL_ENCRYPTION', ''),
            ],
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'MAIL_MAILER' => ['required', 'in:smtp,log,array'],
            'MAIL_SCHEME' => ['nullable', 'in:smtp,smtps'],
            'MAIL_HOST' => ['nullable', 'string', 'max:255'],
            'MAIL_PORT' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'MAIL_USERNAME' => ['nullable', 'string', 'max:255'],
            'MAIL_PASSWORD' => ['nullable', 'string', 'max:255'],
            'MAIL_FROM_ADDRESS' => ['nullable', 'email', 'max:255'],
            'MAIL_FROM_NAME' => ['nullable', 'string', 'max:255'],
            'MAIL_ENCRYPTION' => ['nullable', 'in:tls,ssl'],
        ]);

        if (empty($validated['MAIL_PASSWORD'])) {
            unset($validated['MAIL_PASSWORD']);
        }

        $this->writeEnvValues($validated);
        Artisan::call('config:clear');

        return back()->with('success', 'SMTP settings updated and config cache cleared.');
    }

    public function sendTest(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'test_email' => ['required', 'email'],
        ]);

        try {
            Mail::raw('This is a test email from Youth Group Coaching App SMTP settings.', function ($message) use ($validated) {
                $message->to($validated['test_email'])
                    ->subject('Youth Group SMTP Test Email');
            });
        } catch (Throwable $e) {
            return back()->with('error', 'Test email failed: '.$e->getMessage());
        }

        return back()->with('success', 'Test email sent to '.$validated['test_email'].'.');
    }

    private function writeEnvValues(array $values): void
    {
        $envPath = base_path('.env');
        $content = file_exists($envPath) ? file_get_contents($envPath) : '';

        foreach ($values as $key => $value) {
            $value = $this->formatEnvValue((string) $value);
            $pattern = "/^{$key}=.*$/m";

            if (preg_match($pattern, $content)) {
                $content = preg_replace($pattern, "{$key}={$value}", $content);
            } else {
                $content .= PHP_EOL."{$key}={$value}";
            }
        }

        file_put_contents($envPath, rtrim($content).PHP_EOL);
    }

    private function formatEnvValue(string $value): string
    {
        if ($value === '') {
            return '';
        }

        if (preg_match('/\s|#|"|\'/', $value)) {
            return '"'.str_replace('"', '\"', $value).'"';
        }

        return $value;
    }
}
