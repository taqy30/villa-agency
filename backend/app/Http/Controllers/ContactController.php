<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Traits\SharedDataTrait;
use App\Http\Requests\ContactFormRequest;
use App\Models\ContactSetting;
use App\Notifications\ContactFormNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class ContactController extends Controller
{
    use SharedDataTrait;

    /**
     * Display contact page
     * 
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $sharedData = $this->getSharedData();
        
        // Get contact setting with caching
        $contactSetting = \Illuminate\Support\Facades\Cache::remember('contact_setting', now()->addMinutes(60), function () {
            return ContactSetting::first();
        });
        
        $recaptchaSiteKey = $contactSetting?->recaptcha_site_key;
        
        return view('contact', array_merge($sharedData, compact(
            'contactSetting',
            'recaptchaSiteKey'
        )));
    }

    /**
     * Handle contact form submission dengan sanitasi Laravel
     * 
     * @param ContactFormRequest $request (FormRequest dengan sanitasi otomatis)
     * @return \Illuminate\Http\RedirectResponse
     */
    public function sendMessage(ContactFormRequest $request)
    {
        $contactSetting = ContactSetting::first();

        // Validate reCAPTCHA if configured
        $recaptchaValidation = $this->validateRecaptcha($request, $contactSetting);
        if ($recaptchaValidation !== null) {
            return $recaptchaValidation;
        }

        // Validate recipient email
        $recipientEmail = $contactSetting?->contact_email_recipient;
        if (empty($recipientEmail) || !filter_var($recipientEmail, FILTER_VALIDATE_EMAIL)) {
            Log::warning('Contact form submitted but no valid recipient email configured');
            return back()
                ->withInput()
                ->with('error', 'Konfigurasi email belum lengkap. Silakan isi "Email Recipient" di admin panel Filament (Menu: Pengaturan Contact) dan setup SMTP Gmail di file .env. Lihat PANDUAN_SETUP_GMAIL_SMTP_LANGSUNG.md untuk panduan lengkap.');
        }

        // Send email dengan data yang sudah di-sanitize
        return $this->sendContactEmail($request, $recipientEmail);
    }

    /**
     * Validate contact form data
     * 
     * @param Request $request
     * @param ContactSetting|null $contactSetting
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validateContactForm(Request $request, ?ContactSetting $contactSetting)
    {
        $recaptchaRequired = $contactSetting?->recaptcha_site_key && $contactSetting?->recaptcha_secret_key;
        
        return Validator::make($request->all(), [
            'name' => 'required|string|max:55',
            'email' => 'required|email|max:55',
            'subject' => 'nullable|string|max:55',
            'message' => 'required|string|max:5000',
            'g-recaptcha-response' => $recaptchaRequired ? 'required' : 'nullable',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'message.required' => 'Pesan wajib diisi.',
            'g-recaptcha-response.required' => 'Silakan verifikasi bahwa Anda bukan robot.',
        ]);
    }

    /**
     * Validate reCAPTCHA
     * 
     * @param ContactFormRequest|Request $request
     * @param ContactSetting|null $contactSetting
     * @return \Illuminate\Http\RedirectResponse|null
     */
    protected function validateRecaptcha($request, ?ContactSetting $contactSetting)
    {
        $recaptchaSiteKey = $contactSetting?->recaptcha_site_key;
        $recaptchaSecretKey = $contactSetting?->recaptcha_secret_key;

        if (!$recaptchaSiteKey || !$recaptchaSecretKey) {
            return null; // reCAPTCHA not configured
        }

        $recaptchaResponse = $request->input('g-recaptcha-response');
        
        if (empty($recaptchaResponse)) {
            return back()
                ->withInput()
                ->with('error', 'Silakan verifikasi reCAPTCHA terlebih dahulu.');
        }

        try {
            Log::info('reCAPTCHA verification attempt', [
                'has_response' => !empty($recaptchaResponse),
                'ip' => $request->ip(),
            ]);

            $recaptchaVerify = Http::timeout(10)
                ->withoutVerifying() // Disable SSL verification untuk development
                ->asForm()
                ->post('https://www.google.com/recaptcha/api/siteverify', [
                    'secret' => $recaptchaSecretKey,
                    'response' => $recaptchaResponse,
                    'remoteip' => $request->ip(),
                ]);

            $recaptchaData = $recaptchaVerify->json();
            
            if (!isset($recaptchaData['success']) || !$recaptchaData['success']) {
                $errorMessage = $this->getRecaptchaErrorMessage($recaptchaData['error-codes'] ?? []);
                
                Log::warning('reCAPTCHA verification failed', [
                    'errors' => $recaptchaData['error-codes'] ?? [],
                    'ip' => $request->ip(),
                ]);
                
                return back()
                    ->withInput()
                    ->with('error', $errorMessage);
            }

            return null; // Validation passed
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            Log::error('reCAPTCHA connection error', [
                'error' => $e->getMessage(),
                'ip' => $request->ip(),
            ]);
            
            return back()
                ->withInput()
                ->with('error', 'Tidak dapat terhubung ke server reCAPTCHA. Pastikan koneksi internet aktif dan coba lagi.');
        } catch (\Exception $e) {
            Log::error('reCAPTCHA verification error', [
                'error' => $e->getMessage(),
                'ip' => $request->ip(),
            ]);
            
            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat verifikasi reCAPTCHA: ' . $e->getMessage() . '. Silakan coba lagi atau hubungi administrator.');
        }
    }

    /**
     * Get reCAPTCHA error message based on error codes
     * 
     * @param array $errorCodes
     * @return string
     */
    protected function getRecaptchaErrorMessage(array $errorCodes): string
    {
        $errorMessage = 'Verifikasi reCAPTCHA gagal. ';
        
        if (in_array('missing-input-secret', $errorCodes)) {
            return $errorMessage . 'Secret Key tidak ditemukan. Pastikan Secret Key sudah diisi di Filament Admin.';
        }
        
        if (in_array('invalid-input-secret', $errorCodes)) {
            return $errorMessage . 'Secret Key tidak valid. Pastikan Secret Key yang diisi benar.';
        }
        
        if (in_array('missing-input-response', $errorCodes)) {
            return $errorMessage . 'Response reCAPTCHA tidak ditemukan. Silakan centang reCAPTCHA terlebih dahulu.';
        }
        
        if (in_array('invalid-input-response', $errorCodes)) {
            return $errorMessage . 'Response reCAPTCHA tidak valid. Silakan refresh halaman dan coba lagi.';
        }
        
        if (in_array('bad-request', $errorCodes)) {
            return $errorMessage . 'Request tidak valid. Silakan coba lagi.';
        }
        
        if (in_array('timeout-or-duplicate', $errorCodes)) {
            return $errorMessage . 'Response reCAPTCHA sudah kadaluarsa atau duplikat. Silakan refresh halaman dan coba lagi.';
        }
        
        return $errorMessage . 'Silakan coba lagi.';
    }

    /**
     * Send contact email notification dengan data yang sudah di-sanitize
     * 
     * @param ContactFormRequest $request (Data sudah di-sanitize oleh FormRequest)
     * @param string $recipientEmail
     * @return \Illuminate\Http\RedirectResponse
     */
    protected function sendContactEmail(ContactFormRequest $request, string $recipientEmail)
    {
        try {
            // Ambil data yang sudah di-validasi dan di-sanitize
            $validated = $request->validated();
            
            Log::info('Attempting to send contact form email', [
                'recipient' => $recipientEmail,
                'from' => $validated['email'],
                'mailer' => config('mail.default'),
            ]);

            Notification::route('mail', $recipientEmail)
                ->notify(new ContactFormNotification(
                    $validated['name'],
                    $validated['email'],
                    $validated['subject'] ?? null,
                    $validated['message']
                ));

            Log::info('Contact form email sent successfully', [
                'to' => $recipientEmail,
                'from' => $validated['email'],
            ]);

            return $this->redirectAfterSuccess();
        } catch (\Exception $e) {
            Log::error('Contact form email sending failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'recipient' => $recipientEmail,
            ]);
            
            return $this->redirectWithError($e);
        }
    }

    /**
     * Redirect after successful email sending
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    protected function redirectAfterSuccess()
    {
        $successMessage = 'Terima kasih! Pesan Anda telah terkirim. Kami akan menghubungi Anda segera.';
        $previousUrl = url()->previous();
        $isFromHome = str_contains($previousUrl, route('site.home')) || str_contains($previousUrl, '/#');
        
        if ($isFromHome) {
            return redirect()->to(route('site.home') . '#contact')->with('success', $successMessage);
        }
        
        return back()->with('success', $successMessage);
    }

    /**
     * Redirect with error message
     * 
     * @param \Exception $e
     * @return \Illuminate\Http\RedirectResponse
     */
    protected function redirectWithError(\Exception $e)
    {
        $errorMessage = $this->getEmailErrorMessage($e->getMessage());
        $previousUrl = url()->previous();
        $isFromHome = str_contains($previousUrl, route('site.home')) || str_contains($previousUrl, '/#');
        
        if ($isFromHome) {
            return redirect()->to(route('site.home') . '#contact')
                ->withInput()
                ->with('error', $errorMessage);
        }
        
        return back()
            ->withInput()
            ->with('error', $errorMessage);
    }

    /**
     * Get email error message based on exception
     * 
     * @param string $errorDetails
     * @return string
     */
    protected function getEmailErrorMessage(string $errorDetails): string
    {
        $errorMessage = 'Maaf, terjadi kesalahan saat mengirim pesan. ';
        $guide = 'Lihat PANDUAN_SETUP_GMAIL_SMTP_LANGSUNG.md untuk panduan lengkap.';
        
        if (str_contains($errorDetails, 'Authentication failed') || str_contains($errorDetails, 'login')) {
            return $errorMessage . "Autentikasi email gagal. Pastikan MAIL_USERNAME dan MAIL_PASSWORD (App Password) sudah benar di file .env. {$guide}";
        }
        
        if (str_contains($errorDetails, 'Connection') || str_contains($errorDetails, 'timeout')) {
            return $errorMessage . "Tidak dapat terhubung ke server email. Pastikan MAIL_HOST dan MAIL_PORT sudah benar di file .env. {$guide}";
        }
        
        if (str_contains($errorDetails, 'sendmail') || str_contains($errorDetails, 'exec')) {
            return $errorMessage . "Sendmail tidak dapat dijalankan. Gunakan SMTP langsung dengan mengubah MAIL_MAILER=smtp di file .env. {$guide}";
        }
        
        return $errorMessage . 'Silakan cek konfigurasi email di file .env atau hubungi administrator. Error: ' . substr($errorDetails, 0, 100);
    }
}










