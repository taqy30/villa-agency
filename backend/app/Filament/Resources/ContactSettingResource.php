<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContactSettingResource\Pages;
use App\Filament\Resources\ContactSettingResource\RelationManagers;
use App\Models\ContactSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Log;

class ContactSettingResource extends Resource
{
    protected static ?string $model = ContactSetting::class;

    protected static ?string $navigationIcon = 'heroicon-o-envelope';
    protected static ?string $navigationLabel = 'Pengaturan Contact';
    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Konten Halaman (Multi-Bahasa)')
                    ->description('Isi teks dalam bahasa Indonesia. Akan otomatis diterjemahkan di frontend saat user memilih bahasa English.')
                    ->schema([
                        Forms\Components\TextInput::make('contact_badge_id')
                            ->label('Badge (Indonesia)')
                            ->placeholder('| Kontak')
                            ->maxLength(255)
                            ->required()
                            ->helperText('Masukkan teks badge dalam bahasa Indonesia. Akan otomatis diterjemahkan di frontend.'),
                        Forms\Components\TextInput::make('contact_title_id')
                            ->label('Judul Utama (Indonesia)')
                            ->placeholder('Hubungi Agen Kami')
                            ->maxLength(255)
                            ->required()
                            ->helperText('Masukkan judul dalam bahasa Indonesia. Akan otomatis diterjemahkan di frontend.'),
                        Forms\Components\Textarea::make('contact_description_id')
                            ->label('Deskripsi (Indonesia)')
                            ->rows(4)
                            ->placeholder('Ketika Anda benar-benar membutuhkan template CSS gratis, ingatlah website kami TemplateMo...')
                            ->required()
                            ->helperText('Masukkan deskripsi dalam bahasa Indonesia. Akan otomatis diterjemahkan di frontend.'),
                    ])
                    ->columns(1),
                Forms\Components\Section::make('Background & Maps')
                    ->schema([
                        Forms\Components\FileUpload::make('contact_background_image')
                            ->label('Background Image')
                            ->image()
                            ->imageEditor()
                            ->directory('contact')
                            ->disk('public')
                            ->visibility('public')
                            ->imagePreviewHeight('300')
                            ->maxSize(5120)
                            ->previewable()
                            ->downloadable()
                            ->openable()
                            ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/jpg', 'image/gif', 'image/webp'])
                            ->helperText('Gambar background untuk halaman contact (disarankan 1920x1080). Maks 5MB.')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('contact_maps_embed_url')
                            ->label('Google Maps Embed URL')
                            ->rows(4)
                            ->placeholder('https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d12469.776493332698!2d-80.14036379941481!3d25.907788681148624!2m3!1f357.26927939317244!2f20.870722720054623!3f0!3m2!1i1024!2i768!4f35!3m3!1m2!1s0x88d9add4b4ac788f%3A0xe77469d09480fcdb!2sSunny%20Isles%20Beach!5e1!3m2!1sen!2sth!4v1642869952544!5m2!1sen!2sth')
                            ->helperText('Salin embed URL dari Google Maps. Buka Google Maps, cari lokasi, klik Share > Embed a map, lalu salin URL dari src iframe.')
                            ->columnSpanFull(),
                    ])
                    ->columns(1),
                Forms\Components\Section::make('Contact Information')
                    ->schema([
                        Forms\Components\TextInput::make('contact_phone')
                            ->label('Phone Number')
                            ->placeholder('010-020-0340')
                            ->maxLength(255)
                            ->helperText('Nomor telepon yang akan ditampilkan di halaman contact.'),
                        Forms\Components\TextInput::make('contact_email')
                            ->label('Business Email')
                            ->email()
                            ->placeholder('info@villa.co')
                            ->maxLength(255)
                            ->helperText('Email yang akan ditampilkan di halaman contact.'),
                        Forms\Components\TextInput::make('contact_email_recipient')
                            ->label('Email Recipient (WAJIB - Untuk Menerima Email)')
                            ->email()
                            ->placeholder('admin@villa.co')
                            ->maxLength(255)
                            ->required()
                            ->helperText('Email yang akan menerima pesan dari form contact. WAJIB diisi! Email akan dikirim menggunakan Laravel Notification dengan SMTP Gmail (konfigurasi di file .env).')
                            ->columnSpanFull(),
                    ])
                    ->columns(3),
                Forms\Components\Section::make('Google reCAPTCHA Settings')
                    ->schema([
                        Forms\Components\TextInput::make('recaptcha_site_key')
                            ->label('reCAPTCHA Site Key')
                            ->placeholder('6LeIxAcTAAAAAJcZVRqyHh71UMIEGNQ_MXjiZKhI')
                            ->maxLength(255)
                            ->helperText('Dapatkan Site Key gratis di https://www.google.com/recaptcha/admin/create. Pilih reCAPTCHA v2 "I\'m not a robot" Checkbox.')
                            ->columnSpan(1),
                        Forms\Components\TextInput::make('recaptcha_secret_key')
                            ->label('reCAPTCHA Secret Key')
                            ->placeholder('6LeIxAcTAAAAAGG-vFI1TnRWxMZNFuojJ4WifJWe')
                            ->maxLength(255)
                            ->password()
                            ->helperText('Secret Key dari Google reCAPTCHA. Jangan bagikan ke publik!')
                            ->columnSpan(1),
                    ])
                    ->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('contact_title')
                    ->label('Judul')
                    ->searchable()
                    ->limit(50),
                Tables\Columns\TextColumn::make('contact_phone')
                    ->label('Phone')
                    ->searchable()
                    ->limit(20),
                Tables\Columns\TextColumn::make('contact_email')
                    ->label('Email')
                    ->searchable()
                    ->limit(30),
                Tables\Columns\TextColumn::make('contact_email_recipient')
                    ->label('Email Recipient')
                    ->searchable()
                    ->limit(30),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Terakhir Diupdate')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('id', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListContactSettings::route('/'),
            'create' => Pages\CreateContactSetting::route('/create'),
            'edit' => Pages\EditContactSetting::route('/{record}/edit'),
        ];
    }

    public static function canCreate(): bool
    {
        // Only allow one contact setting record
        // Simplified check to avoid timeout issues
        try {
            // Use a simple exists check instead of count for better performance
            return !ContactSetting::exists();
        } catch (\Exception $e) {
            // If there's any error, allow creation to avoid blocking
            Log::warning('Error checking contact setting: ' . $e->getMessage());
            return true;
        }
    }
}
