<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\ContactSetting;

class ContactFormRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Semua user bisa submit contact form
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $contactSetting = ContactSetting::first();
        $recaptchaRequired = $contactSetting?->recaptcha_site_key && $contactSetting?->recaptcha_secret_key;

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                'min:2',
                'regex:/^[a-zA-Z\s\p{L}\'\-\.]+$/u', // Hanya huruf, spasi, dan karakter khusus nama
            ],
            'email' => [
                'required',
                'email:rfc,dns', // Validasi email dengan RFC dan DNS check
                'max:255',
            ],
            'subject' => [
                'nullable',
                'string',
                'max:255',
            ],
            'message' => [
                'required',
                'string',
                'min:10',
                'max:5000',
            ],
            'g-recaptcha-response' => $recaptchaRequired ? 'required|string' : 'nullable',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama wajib diisi.',
            'name.min' => 'Nama minimal 2 karakter.',
            'name.max' => 'Nama maksimal 255 karakter.',
            'name.regex' => 'Nama hanya boleh berisi huruf, spasi, dan karakter khusus nama.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 255 karakter.',
            'subject.max' => 'Subject maksimal 255 karakter.',
            'message.required' => 'Pesan wajib diisi.',
            'message.min' => 'Pesan minimal 10 karakter.',
            'message.max' => 'Pesan maksimal 5000 karakter.',
            'g-recaptcha-response.required' => 'Silakan verifikasi bahwa Anda bukan robot.',
        ];
    }

    /**
     * Prepare the data for validation.
     * Sanitasi input sebelum validasi
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => $this->sanitizeString($this->name ?? ''),
            'email' => $this->sanitizeEmail($this->email ?? ''),
            'subject' => $this->sanitizeString($this->subject ?? ''),
            'message' => $this->sanitizeString($this->message ?? ''),
        ]);
    }

    /**
     * Sanitasi string input
     * Menghapus tag HTML, whitespace berlebihan, dan karakter berbahaya
     *
     * @param string|null $value
     * @return string
     */
    protected function sanitizeString(?string $value): string
    {
        if (empty($value)) {
            return '';
        }

        // Hapus tag HTML
        $value = strip_tags($value);
        
        // Hapus karakter kontrol dan karakter berbahaya
        $value = preg_replace('/[\x00-\x1F\x7F]/u', '', $value);
        
        // Trim whitespace
        $value = trim($value);
        
        // Hapus whitespace berlebihan
        $value = preg_replace('/\s+/', ' ', $value);
        
        return $value;
    }

    /**
     * Sanitasi email input
     *
     * @param string|null $value
     * @return string
     */
    protected function sanitizeEmail(?string $value): string
    {
        if (empty($value)) {
            return '';
        }

        // Trim dan lowercase
        $value = strtolower(trim($value));
        
        // Hapus karakter berbahaya
        $value = filter_var($value, FILTER_SANITIZE_EMAIL);
        
        return $value;
    }

    /**
     * Get validated and sanitized data
     * Data sudah di-sanitize di prepareForValidation
     *
     * @return array<string, mixed>
     */
    public function validated($key = null, $default = null): array
    {
        $validated = parent::validated($key, $default);
        
        // Additional sanitization untuk output
        return [
            'name' => htmlspecialchars($validated['name'] ?? '', ENT_QUOTES, 'UTF-8'),
            'email' => filter_var($validated['email'] ?? '', FILTER_SANITIZE_EMAIL),
            'subject' => isset($validated['subject']) ? htmlspecialchars($validated['subject'], ENT_QUOTES, 'UTF-8') : null,
            'message' => htmlspecialchars($validated['message'] ?? '', ENT_QUOTES, 'UTF-8'),
            'g-recaptcha-response' => $validated['g-recaptcha-response'] ?? null,
        ];
    }
}
