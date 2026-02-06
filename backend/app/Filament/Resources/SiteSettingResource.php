<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SiteSettingResource\Pages;
use App\Models\SiteSetting;
use Filament\Forms;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Tabs\Tab as TabsTab;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class SiteSettingResource extends Resource
{
    /**
     * Helper function untuk auto-translate dari Indonesia ke English
     * Returns a closure that can be used in afterStateUpdated
     */
    protected static ?string $model = SiteSetting::class;
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationLabel = 'Pengaturan Situs';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Tabs::make('Landing Builder')
                ->tabs([
                    TabsTab::make('Brand & Warna')
                        ->schema([
                            Forms\Components\Select::make('brand_type')
                                ->label('Tipe Brand')
                                ->options([
                                    'text' => 'Teks',
                                    'logo' => 'Logo/Gambar',
                                ])
                                ->required()
                                ->default('text')
                                ->live()
                                ->helperText('Pilih apakah brand navbar menggunakan teks atau gambar logo.'),
                            Forms\Components\TextInput::make('brand_text')
                                ->label('Teks Brand')
                                ->placeholder('Contoh: Villa, Villa Agency, dll')
                                ->maxLength(255)
                                ->required(fn (Forms\Get $get) => $get('brand_type') === 'text')
                                ->visible(fn (Forms\Get $get) => $get('brand_type') === 'text')
                                ->live(onBlur: true)
                                ->helperText('Masukkan teks yang akan ditampilkan sebagai brand di navbar.'),
                            Forms\Components\FileUpload::make('brand_logo_path')
                                ->label('Logo/Gambar Brand')
                                ->image()
                                ->directory('site-settings')
                                ->disk('public')
                                ->visibility('public')
                                ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/jpg', 'image/gif', 'image/webp'])
                                ->maxSize(5120)
                                ->imagePreviewHeight('200')
                                ->previewable()
                                ->downloadable()
                                ->openable()
                                ->imageEditor()
                                ->dehydrated(fn ($state) => filled($state))
                                ->visible(fn (Forms\Get $get) => $get('brand_type') === 'logo')
                                ->required(fn (Forms\Get $get) => $get('brand_type') === 'logo' && blank($get('brand_logo_path')))
                                ->live(onBlur: true)
                                ->helperText('Upload gambar logo brand. Maks 5MB. Upload gambar baru untuk mengganti.'),
                            Forms\Components\Placeholder::make('preview')
                                ->label('Preview Brand')
                                ->live()
                                ->content(function (Forms\Get $get) {
                                    $type = $get('brand_type');
                                    $text = $get('brand_text');
                                    $logo = $get('brand_logo_path');
                                    
                                    $html = '<div style="padding:12px;border:1px dashed #ddd;border-radius:6px;background:#f9f9f9">';
                                    
                                    if ($type === 'logo' && $logo) {
                                        try {
                                            $url = null;
                                            if ($logo instanceof TemporaryUploadedFile) {
                                                $url = $logo->temporaryUrl();
                                            } elseif (is_string($logo) && str_starts_with($logo, 'livewire-file:')) {
                                                $temp = TemporaryUploadedFile::unserializeFromLivewireRequest($logo);
                                                $url = $temp->temporaryUrl();
                                            } else {
                                                $logoPath = is_array($logo) ? ($logo[0] ?? null) : $logo;
                                                if (is_string($logoPath) && $logoPath !== '') {
                                                    $logoPath = ltrim(str_replace('\\', '/', $logoPath), '/');
                                                    $url = asset('storage/' . $logoPath);
                                                }
                                            }
                                            if ($url) {
                                                $html .= '<img src="' . e($url) . '" alt="Logo Preview" style="max-height:50px;max-width:200px;object-fit:contain">';
                                                $html .= '<div style="font-size:11px;color:#999;margin-top:4px">Ini adalah preview logo brand di navbar</div>';
                                            } else {
                                                $html .= '<div style="color:#999;font-size:12px">Gambar akan muncul setelah di-upload</div>';
                                            }
                                        } catch (\Throwable $e) {
                                            $html .= '<div style="color:#999;font-size:12px">Gambar akan muncul setelah di-upload</div>';
                                        }
                                    } elseif ($type === 'text' && $text) {
                                        $html .= '<div style="font-size:24px;font-weight:bold;color:#1e1e1e">' . e($text) . '</div>';
                                        $html .= '<div style="font-size:11px;color:#999;margin-top:4px">Ini adalah preview teks brand di navbar</div>';
                                    } else {
                                        $html .= '<div style="color:#999;font-size:12px">Preview akan muncul di sini setelah Anda mengisi form</div>';
                                    }
                                    
                                    $html .= '</div>';
                                    
                                    return new \Illuminate\Support\HtmlString($html);
                                })
                                ->columnSpanFull(),
                        ]),
                    TabsTab::make('Topbar Items')
                        ->schema([
                            Forms\Components\Repeater::make('topbar_items')
                                ->label('Item Topbar')
                                ->schema([
                                    Forms\Components\Select::make('type')
                                        ->label('Tipe Item')
                                        ->options([
                                            'text' => 'Teks (Tidak dapat diklik)',
                                            'link' => 'Link (Dapat diklik)',
                                        ])
                                        ->required()
                                        ->default('text')
                                        ->live(),
                                    Forms\Components\TextInput::make('label')
                                        ->label('Teks/Label')
                                        ->required()
                                        ->maxLength(255)
                                        ->placeholder('Contoh: info@company.com, +62 123 456 789')
                                        ->helperText('Masukkan teks yang akan ditampilkan di topbar.'),
                                    Forms\Components\TextInput::make('url')
                                        ->label('URL/Link')
                                        ->url()
                                        ->maxLength(255)
                                        ->placeholder('https://example.com atau mailto:info@example.com')
                                        ->visible(fn (Forms\Get $get) => $get('type') === 'link')
                                        ->helperText('Masukkan URL lengkap.'),
                                    Forms\Components\TextInput::make('icon_class')
                                        ->label('Icon Class (Opsional)')
                                        ->placeholder('fa fa-envelope, fa fa-phone')
                                        ->maxLength(255),
                                ])
                                ->defaultItems(0)
                                ->addActionLabel('Tambah Item Topbar')
                                ->collapsible()
                                ->itemLabel(fn (array $state): ?string => $state['label'] ?? 'Item Baru')
                                ->columnSpanFull(),
                        ]),
                    TabsTab::make('Navbar Items')
                        ->schema([
                            Forms\Components\Repeater::make('navbar_items')
                                ->label('Menu Navbar')
                                ->schema([
                                    Forms\Components\TextInput::make('label')
                                        ->label('Teks Menu')
                                        ->required()
                                        ->maxLength(255)
                                        ->placeholder('Contoh: Home, Properties, About Us'),
                                    Forms\Components\TextInput::make('url')
                                        ->label('Link/URL')
                                        ->required()
                                        ->maxLength(255)
                                        ->placeholder('/ atau /about atau /contact'),
                                ])
                                ->defaultItems(0)
                                ->addActionLabel('Tambah Menu')
                                ->collapsible()
                                ->itemLabel(fn (array $state): ?string => $state['label'] ?? 'Menu Baru')
                                ->reorderable()
                                ->columnSpanFull(),
                        ]),
                    TabsTab::make('Carousel Slides')
                        ->schema([
                            Forms\Components\Repeater::make('carousel_slides')
                                ->label('Slide Carousel')
                                ->schema([
                                    Forms\Components\FileUpload::make('image_path')
                                        ->label('Foto Slide')
                                        ->image()
                                        ->directory('carousel')
                                        ->disk('public')
                                        ->visibility('public')
                                        ->imagePreviewHeight('300')
                                        ->maxSize(5120)
                                        ->previewable()
                                        ->downloadable()
                                        ->openable()
                                        ->imageEditor()
                                        ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/jpg', 'image/gif', 'image/webp'])
                                        ->helperText('Upload gambar 1920x800 (disarankan). Maks 5MB. Upload gambar baru untuk mengganti.')
                                        ->columnSpanFull(),
                                    Forms\Components\TextInput::make('category_id')
                                        ->label('Kategori/Lokasi (Indonesia)')
                                        ->maxLength(255)
                                        ->placeholder('Contoh: Jakarta, Indonesia')
                                        ->required()
                                        ->helperText('Masukkan kategori/lokasi dalam bahasa Indonesia. Akan otomatis diterjemahkan di frontend.'),
                                    Forms\Components\Textarea::make('headline_id')
                                        ->label('Headline/Judul (Indonesia)')
                                        ->rows(3)
                                        ->placeholder('Contoh: Cepat! Dapatkan Villa Terbaik untuk Anda')
                                        ->required()
                                        ->helperText('Masukkan headline dalam bahasa Indonesia. Akan otomatis diterjemahkan di frontend.'),
                                ])
                                ->defaultItems(0)
                                ->addActionLabel('Tambah Slide')
                                ->collapsible()
                                ->itemLabel(fn (array $state): ?string => $state['category'] ?? ($state['headline'] ?? 'Slide Baru'))
                                ->reorderable()
                                ->columnSpanFull(),
                        ]),
                    TabsTab::make('Featured Section')
                        ->schema([
                            Forms\Components\FileUpload::make('featured_image_path')
                                ->label('Foto Utama')
                                ->image()
                                ->imageEditor()
                                ->directory('featured')
                                ->disk('public')
                                ->visibility('public')
                                ->imagePreviewHeight('300')
                                ->maxSize(5120)
                                ->previewable()
                                ->downloadable()
                                ->openable()
                                ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/jpg', 'image/gif', 'image/webp'])
                                ->helperText('Gambar besar sisi kiri (disarankan 1200x800). Maks 5MB. Upload gambar baru untuk mengganti.')
                                ->columnSpanFull(),
                            Forms\Components\FileUpload::make('featured_icon_path')
                                ->label('Foto Ikon Kecil')
                                ->image()
                                ->imageEditor()
                                ->directory('featured/icons')
                                ->disk('public')
                                ->visibility('public')
                                ->imagePreviewHeight('150')
                                ->maxSize(1024)
                                ->previewable()
                                ->downloadable()
                                ->openable()
                                ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/jpg', 'image/gif', 'image/webp'])
                                ->helperText('Ikon bulat di pojok kiri. PNG transparan disarankan. Upload gambar baru untuk mengganti.')
                                ->columnSpanFull(),
                            Forms\Components\TextInput::make('featured_badge_id')
                                ->label('Badge Kecil (Indonesia)')
                                ->placeholder('| Unggulan')
                                ->maxLength(255)
                                ->required()
                                ->live(onBlur: true)
                                ->debounce('1000ms')
                                ->helperText('Masukkan teks badge dalam bahasa Indonesia.'),
                            Forms\Components\TextInput::make('featured_title_id')
                                ->label('Judul Utama (Indonesia)')
                                ->placeholder('Apartemen Terbaik & Pemandangan Laut')
                                ->maxLength(255)
                                ->required()
                                ->live(onBlur: true)
                                ->debounce('1000ms')
                                ->helperText('Masukkan judul dalam bahasa Indonesia.'),
                            Forms\Components\Repeater::make('featured_questions')
                                ->label('Accordion (Multi-Bahasa)')
                                ->schema([
                                    Forms\Components\TextInput::make('title_id')
                                        ->label('Judul (Indonesia)')
                                        ->maxLength(255)
                                        ->placeholder('Contoh: Link berguna terbaik ?')
                                        ->required()
                                        ->helperText('Masukkan judul dalam bahasa Indonesia.'),
                                    Forms\Components\Textarea::make('content_id')
                                        ->label('Konten (Indonesia)')
                                        ->rows(3)
                                        ->placeholder('Contoh: Dapatkan template website villa terbaik...')
                                        ->required()
                                        ->helperText('Masukkan konten dalam bahasa Indonesia.'),
                                ])
                                ->collapsed()
                                ->addActionLabel('Tambah Pertanyaan')
                                ->columnSpanFull(),
                            Forms\Components\Repeater::make('featured_info_items')
                                ->label('Info Cards (Multi-Bahasa)')
                                ->schema([
                                    Forms\Components\FileUpload::make('icon_path')
                                        ->label('Foto Ikon')
                                        ->image()
                                        ->directory('featured/info-icons')
                                        ->disk('public')
                                        ->visibility('public')
                                        ->imagePreviewHeight('150')
                                        ->maxSize(1024)
                                        ->previewable()
                                        ->downloadable()
                                        ->openable()
                                        ->imageEditor()
                                        ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/jpg', 'image/gif', 'image/webp'])
                                        ->helperText('Upload ikon untuk info card. Maks 1MB.')
                                        ->columnSpanFull(),
                                    Forms\Components\TextInput::make('title_id')
                                        ->label('Judul (Indonesia)')
                                        ->maxLength(255)
                                        ->placeholder('Contoh: 250 m²')
                                        ->required()
                                        ->helperText('Masukkan judul dalam bahasa Indonesia.'),
                                    Forms\Components\TextInput::make('subtitle_id')
                                        ->label('Subjudul (Indonesia)')
                                        ->maxLength(255)
                                        ->placeholder('Contoh: Total Luas Bangunan')
                                        ->required()
                                        ->helperText('Masukkan subjudul dalam bahasa Indonesia.'),
                                ])
                                ->columns(1)
                                ->addActionLabel('Tambah Info')
                                ->columnSpanFull(),
                        ]),
                    TabsTab::make('Video View')
                        ->schema([
                            Forms\Components\TextInput::make('video_badge_id')
                                ->label('Badge Kecil (Indonesia)')
                                ->placeholder('| Tonton Video')
                                ->maxLength(255)
                                ->required()
                                ->live(onBlur: true)
                                ->debounce('1000ms')
                                ->helperText('Masukkan teks badge dalam bahasa Indonesia.'),
                            Forms\Components\TextInput::make('video_title_id')
                                ->label('Judul Video (Indonesia)')
                                ->placeholder('Dapatkan Pandangan Lebih Dekat & Perasaan Berbeda')
                                ->maxLength(255)
                                ->required()
                                ->live(onBlur: true)
                                ->debounce('1000ms')
                                ->helperText('Masukkan judul dalam bahasa Indonesia.'),
                            Forms\Components\FileUpload::make('video_thumbnail_path')
                                ->label('Foto Thumbnail Video')
                                ->image()
                                ->imageEditor()
                                ->directory('video')
                                ->disk('public')
                                ->visibility('public')
                                ->imagePreviewHeight('300')
                                ->maxSize(5120)
                                ->previewable()
                                ->downloadable()
                                ->openable()
                                ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/jpg', 'image/gif', 'image/webp'])
                                ->helperText('Gambar thumbnail untuk video player (disarankan 1920x1080). Maks 5MB. Upload gambar baru untuk mengganti.')
                                ->columnSpanFull(),
                            Forms\Components\TextInput::make('video_url')
                                ->label('URL Video')
                                ->url()
                                ->placeholder('https://youtube.com/watch?v=... atau https://vimeo.com/...')
                                ->maxLength(500)
                                ->helperText('Masukkan URL lengkap video YouTube, Vimeo, atau platform video lainnya.')
                                ->columnSpanFull(),
                            Forms\Components\Placeholder::make('video_preview')
                                ->label('Preview Video Section')
                                ->live()
                                ->content(function (Forms\Get $get) {
                                    $badge = $get('video_badge') ?: '| Video View';
                                    $title = $get('video_title') ?: 'Get Closer View & Different Feeling';
                                    $thumbnail = $get('video_thumbnail_path');
                                    $url = $get('video_url') ?: 'https://youtube.com';
                                    
                                    $html = '<div style="padding:16px;border:1px dashed #ddd;border-radius:6px;background:#f9f9f9">';
                                    $html .= '<div style="font-size:12px;color:#64748b;margin-bottom:8px">' . e($badge) . '</div>';
                                    $html .= '<div style="font-size:18px;font-weight:bold;color:#1e1e1e;margin-bottom:12px">' . e($title) . '</div>';
                                    
                                    if ($thumbnail) {
                                        try {
                                            $thumbUrl = null;
                                            if ($thumbnail instanceof TemporaryUploadedFile) {
                                                $thumbUrl = $thumbnail->temporaryUrl();
                                            } elseif (is_string($thumbnail) && str_starts_with($thumbnail, 'livewire-file:')) {
                                                $temp = TemporaryUploadedFile::unserializeFromLivewireRequest($thumbnail);
                                                $thumbUrl = $temp->temporaryUrl();
                                            } else {
                                                $thumbPath = is_array($thumbnail) ? ($thumbnail[0] ?? null) : $thumbnail;
                                                if (is_string($thumbPath) && $thumbPath !== '') {
                                                    $thumbPath = ltrim(str_replace('\\', '/', $thumbPath), '/');
                                                    $thumbPath = preg_replace('#^(?:storage|public)/#', '', $thumbPath);
                                                    $thumbUrl = asset('storage/' . $thumbPath);
                                                }
                                            }
                                            if ($thumbUrl) {
                                                $html .= '<div style="position:relative;width:100%;max-width:600px;margin:0 auto;border-radius:8px;overflow:hidden;box-shadow:0 4px 12px rgba(0,0,0,0.1)">';
                                                $html .= '<img src="' . e($thumbUrl) . '" alt="Video Thumbnail" style="width:100%;height:auto;display:block">';
                                                $html .= '<div style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:60px;height:60px;background:rgba(255,255,255,0.9);border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer">';
                                                $html .= '<div style="width:0;height:0;border-left:20px solid #f97316;border-top:12px solid transparent;border-bottom:12px solid transparent;margin-left:4px"></div>';
                                                $html .= '</div>';
                                                $html .= '</div>';
                                            }
                                        } catch (\Throwable $e) {
                                            $html .= '<div style="color:#999;font-size:12px;padding:40px;text-align:center;background:#f1f5f9;border-radius:8px">Gambar thumbnail akan muncul setelah di-upload</div>';
                                        }
                                    } else {
                                        $html .= '<div style="color:#999;font-size:12px;padding:40px;text-align:center;background:#f1f5f9;border-radius:8px">Upload thumbnail untuk melihat preview</div>';
                                    }
                                    
                                    $html .= '<div style="font-size:11px;color:#64748b;margin-top:8px;text-align:center">Link: ' . e($url) . '</div>';
                                    $html .= '</div>';
                                    
                                    return new \Illuminate\Support\HtmlString($html);
                                })
                                ->columnSpanFull(),
                        ]),
                    TabsTab::make('Fun Facts')
                        ->schema([
                            Forms\Components\Repeater::make('fun_facts_items')
                                ->label('Item Statistik (Multi-Bahasa)')
                                ->schema([
                                    Forms\Components\TextInput::make('number')
                                        ->label('Angka')
                                        ->required()
                                        ->numeric()
                                        ->default(0)
                                        ->minValue(0)
                                        ->maxValue(999999)
                                        ->placeholder('34')
                                        ->helperText('Angka yang akan ditampilkan (akan dihitung dengan animasi)')
                                        ->columnSpanFull(),
                                    Forms\Components\TextInput::make('title_id')
                                        ->label('Judul Baris Pertama (Indonesia)')
                                        ->maxLength(255)
                                        ->placeholder('Bangunan')
                                        ->required()
                                        ->helperText('Masukkan judul dalam bahasa Indonesia. Akan otomatis diterjemahkan ke English.'),
                                    Forms\Components\TextInput::make('subtitle_id')
                                        ->label('Judul Baris Kedua (Indonesia)')
                                        ->maxLength(255)
                                        ->placeholder('Selesai Sekarang')
                                        ->required()
                                        ->helperText('Masukkan subjudul dalam bahasa Indonesia. Akan otomatis diterjemahkan ke English.'),
                                ])
                                ->defaultItems(3)
                                ->minItems(1)
                                ->maxItems(6)
                                ->addActionLabel('Tambah Statistik')
                                ->collapsible()
                                ->itemLabel(fn (array $state): ?string => ($state['number'] ?? '0') . ' - ' . ($state['title'] ?? 'Item Baru'))
                                ->reorderable()
                                ->columns(3)
                                ->columnSpanFull()
                                ->helperText('Tambahkan statistik yang ingin ditampilkan. Minimal 1 item, maksimal 6 item.'),
                            Forms\Components\Placeholder::make('fun_facts_preview')
                                ->label('Preview Fun Facts Section')
                                ->live()
                                ->content(function (Forms\Get $get) {
                                    $items = $get('fun_facts_items') ?? [];
                                    
                                    if (empty($items)) {
                                        $items = [
                                            ['number' => 34, 'title' => 'Buildings', 'subtitle' => 'Finished Now'],
                                            ['number' => 12, 'title' => 'Years', 'subtitle' => 'Experience'],
                                            ['number' => 24, 'title' => 'Awards', 'subtitle' => 'Won 2023'],
                                        ];
                                    }
                                    
                                    $html = '<div style="padding:16px;border:1px dashed #ddd;border-radius:6px;background:#f9f9f9">';
                                    $html .= '<div style="display:flex;gap:16px;flex-wrap:wrap">';
                                    
                                    foreach ($items as $item) {
                                        $number = $item['number'] ?? 0;
                                        $title = $item['title'] ?? '';
                                        $subtitle = $item['subtitle'] ?? '';
                                        
                                        $html .= '<div style="flex:1;min-width:200px;padding:20px;background:linear-gradient(135deg, #fff5f5 0%, #ffe5e5 100%);border-radius:12px;border:1px solid #fecaca;position:relative">';
                                        $html .= '<div style="position:absolute;top:-8px;right:-8px;width:16px;height:16px;background:#f97316;border-radius:50%"></div>';
                                        $html .= '<div style="font-size:36px;font-weight:bold;color:#f97316;margin-bottom:8px">' . e($number) . '</div>';
                                        $html .= '<div style="font-size:14px;color:#1e1e1e;line-height:1.4">';
                                        $html .= '<strong>' . e($title) . '</strong><br>';
                                        $html .= '<span style="color:#64748b">' . e($subtitle) . '</span>';
                                        $html .= '</div>';
                                        $html .= '</div>';
                                    }
                                    
                                    $html .= '</div>';
                                    $html .= '</div>';
                                    
                                    return new \Illuminate\Support\HtmlString($html);
                                })
                                ->columnSpanFull(),
                        ]),
                    TabsTab::make('Best Deal')
                        ->schema([
                            Forms\Components\TextInput::make('best_deal_badge_id')
                                ->label('Badge Kecil (Indonesia)')
                                ->placeholder('| Penawaran Terbaik')
                                ->maxLength(255)
                                ->required()
                                ->live(onBlur: true)
                                ->debounce('1000ms')
                                ->helperText('Masukkan teks badge dalam bahasa Indonesia.'),
                            Forms\Components\TextInput::make('best_deal_title_id')
                                ->label('Judul Utama (Indonesia)')
                                ->placeholder('Temukan Penawaran Terbaik Anda Sekarang!')
                                ->maxLength(255)
                                ->required()
                                ->live(onBlur: true)
                                ->debounce('1000ms')
                                ->helperText('Masukkan judul dalam bahasa Indonesia.'),
                            Forms\Components\Repeater::make('best_deal_tabs')
                                ->label('Tab Best Deal (Multi-Bahasa)')
                                ->schema([
                                    Forms\Components\Section::make('Informasi Tab')
                                        ->schema([
                                            Forms\Components\TextInput::make('tab_label_id')
                                                ->label('Label Tab (Indonesia)')
                                                ->maxLength(255)
                                                ->placeholder('Apartemen, Rumah Villa, Penthouse')
                                                ->required()
                                                ->live(onBlur: true)
                                                ->debounce('500ms')
                                                ->helperText('Masukkan label tab dalam bahasa Indonesia. Akan otomatis diterjemahkan ke English.'),
                                            Forms\Components\FileUpload::make('image_path')
                                                ->label('Foto')
                                                ->image()
                                                ->imageEditor()
                                                ->directory('best-deal')
                                                ->disk('public')
                                                ->visibility('public')
                                                ->imagePreviewHeight('300')
                                                ->maxSize(5120)
                                                ->previewable()
                                                ->downloadable()
                                                ->openable()
                                                ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/jpg', 'image/gif', 'image/webp'])
                                                ->helperText('Gambar untuk tab ini (disarankan 800x600). Maks 5MB. Upload gambar baru untuk mengganti.')
                                                ->columnSpanFull(),
                                        ])
                                        ->columns(2)
                                        ->collapsible(),
                                    Forms\Components\Repeater::make('info_items')
                                        ->label('Item Info (Sisi Kiri) - Multi-Bahasa')
                                        ->schema([
                                            Forms\Components\TextInput::make('label_id')
                                                ->label('Label (Indonesia)')
                                                ->maxLength(255)
                                                ->placeholder('Total Luas Bangunan, Lantai, dll')
                                                ->required()
                                                ->live(onBlur: true)
                                                ->debounce('500ms')
                                                ->helperText('Masukkan label dalam bahasa Indonesia. Akan otomatis diterjemahkan ke English.'),
                                            Forms\Components\TextInput::make('value')
                                                ->label('Nilai')
                                                ->required()
                                                ->maxLength(255)
                                                ->placeholder('185 m2, 26th, 4, Yes, Bank')
                                                ->helperText('Nilai untuk item info (contoh: 185 m2, 26th) - Sama untuk semua bahasa'),
                                        ])
                                        ->columns(2)
                                        ->defaultItems(0)
                                        ->addActionLabel('Tambah Item Info')
                                        ->collapsible()
                                        ->itemLabel(fn (array $state): ?string => ($state['label'] ?? 'Item Baru') . ': ' . ($state['value'] ?? ''))
                                        ->columnSpanFull()
                                        ->helperText('Tambahkan item info yang akan ditampilkan di sisi kiri (contoh: Total Flat Space, Floor number, dll)'),
                                    Forms\Components\Section::make('Keterangan Info (Sisi Kanan)')
                                        ->schema([
                                            Forms\Components\TextInput::make('info_title_id')
                                                ->label('Judul Info Section (Indonesia)')
                                                ->maxLength(255)
                                                ->placeholder('Info Tambahan Tentang Properti')
                                                ->live(onBlur: true)
                                                ->debounce('500ms')
                                                ->helperText('Masukkan judul dalam bahasa Indonesia. Akan otomatis diterjemahkan ke English.'),
                                            Forms\Components\Textarea::make('info_description_id')
                                                ->label('Deskripsi Info (Indonesia)')
                                                ->rows(4)
                                                ->placeholder('Lorem ipsum dolor sit amet...')
                                                ->live(onBlur: true)
                                                ->debounce('800ms')
                                                ->helperText('Masukkan deskripsi dalam bahasa Indonesia. Akan otomatis diterjemahkan ke English. Bisa menggunakan HTML seperti &lt;br&gt; untuk line break.'),
                                        ])
                                        ->collapsible(),
                                    Forms\Components\Section::make('Tombol')
                                        ->schema([
                                            Forms\Components\TextInput::make('button_text')
                                                ->label('Teks Tombol')
                                                ->maxLength(255)
                                                ->placeholder('Schedule a visit')
                                                ->default('Schedule a visit')
                                                ->columnSpan(1),
                                            Forms\Components\TextInput::make('button_url')
                                                ->label('URL Tombol')
                                                ->url()
                                                ->maxLength(500)
                                                ->placeholder('/properties/details atau #')
                                                ->default('#')
                                                ->helperText('URL untuk tombol (contoh: /properties/details atau # untuk anchor)')
                                                ->columnSpan(1),
                                        ])
                                        ->columns(2)
                                        ->collapsible(),
                                ])
                                ->defaultItems(3)
                                ->minItems(1)
                                ->maxItems(5)
                                ->addActionLabel('Tambah Tab')
                                ->collapsible()
                                ->itemLabel(fn (array $state): ?string => $state['tab_label'] ?? 'Tab Baru')
                                ->reorderable()
                                ->columnSpanFull()
                                ->helperText('Tambahkan tab untuk best deal. Minimal 1 tab, maksimal 5 tab. Setiap tab akan menampilkan: gambar, item info (sisi kiri), dan keterangan (sisi kanan).'),
                            Forms\Components\Placeholder::make('best_deal_preview')
                                ->label('Preview Best Deal Section')
                                ->live()
                                ->content(function (Forms\Get $get) {
                                    $badge = $get('best_deal_badge') ?: '| Best Deal';
                                    $title = $get('best_deal_title') ?: 'Find Your Best Deal Right Now!';
                                    $tabs = $get('best_deal_tabs') ?? [];
                                    
                                    if (empty($tabs)) {
                                        $tabs = [
                                            ['tab_label' => 'Appartment', 'info_items' => [
                                                ['label' => 'Total Flat Space', 'value' => '185 m2'],
                                                ['label' => 'Floor number', 'value' => '26th'],
                                            ]],
                                        ];
                                    }
                                    
                                    $html = '<div style="padding:16px;border:1px dashed #ddd;border-radius:6px;background:#f9f9f9">';
                                    $html .= '<div style="font-size:12px;color:#64748b;margin-bottom:8px">' . e($badge) . '</div>';
                                    $html .= '<div style="font-size:18px;font-weight:bold;color:#1e1e1e;margin-bottom:16px">' . e($title) . '</div>';
                                    
                                    if (!empty($tabs)) {
                                        $html .= '<div style="display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap">';
                                        foreach ($tabs as $idx => $tab) {
                                            $idxNum = (int) $idx;
                                            $label = $tab['tab_label'] ?? 'Tab ' . ($idxNum + 1);
                                            $isActive = $idxNum === 0;
                                            $bgColor = $isActive ? '#f97316' : '#1e1e1e';
                                            $html .= '<div style="padding:8px 16px;background:' . $bgColor . ';color:#fff;border-radius:6px;font-size:14px;cursor:pointer">' . e($label) . '</div>';
                                        }
                                        $html .= '</div>';
                                        
                                        // Preview tab pertama
                                        $firstTab = $tabs[0] ?? [];
                                        if (!empty($firstTab)) {
                                            $html .= '<div style="border:1px solid #e5e7eb;border-radius:8px;padding:16px;background:#fff">';
                                            $html .= '<div style="display:grid;grid-template-columns:1fr 2fr 1fr;gap:16px;margin-bottom:12px">';
                                            
                                            // Info items
                                            $infoItems = $firstTab['info_items'] ?? [];
                                            if (!empty($infoItems)) {
                                                $html .= '<div style="background:#f9fafb;padding:12px;border-radius:6px">';
                                                foreach ($infoItems as $item) {
                                                    $html .= '<div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #e5e7eb">';
                                                    $html .= '<span style="color:#64748b">' . e($item['label'] ?? '') . '</span>';
                                                    $html .= '<span style="font-weight:bold;color:#1e1e1e">' . e($item['value'] ?? '') . '</span>';
                                                    $html .= '</div>';
                                                }
                                                $html .= '</div>';
                                            }
                                            
                                            // Image placeholder
                                            $imagePath = $firstTab['image_path'] ?? null;
                                            if ($imagePath) {
                                                try {
                                                    $imgUrl = null;
                                                    if ($imagePath instanceof TemporaryUploadedFile) {
                                                        $imgUrl = $imagePath->temporaryUrl();
                                                    } elseif (is_string($imagePath) && str_starts_with($imagePath, 'livewire-file:')) {
                                                        $temp = TemporaryUploadedFile::unserializeFromLivewireRequest($imagePath);
                                                        $imgUrl = $temp->temporaryUrl();
                                                    } else {
                                                        $imgPath = is_array($imagePath) ? ($imagePath[0] ?? null) : $imagePath;
                                                        if (is_string($imgPath) && $imgPath !== '') {
                                                            $imgPath = ltrim(str_replace('\\', '/', $imgPath), '/');
                                                            $imgPath = preg_replace('#^(?:storage|public)/#', '', $imgPath);
                                                            $imgUrl = asset('storage/' . $imgPath);
                                                        }
                                                    }
                                                    if ($imgUrl) {
                                                        $html .= '<div><img src="' . e($imgUrl) . '" alt="Preview" style="width:100%;border-radius:6px"></div>';
                                                    } else {
                                                        $html .= '<div style="background:#f1f5f9;padding:60px;text-align:center;border-radius:6px;color:#94a3b8">Gambar akan muncul setelah di-upload</div>';
                                                    }
                                                } catch (\Throwable $e) {
                                                    $html .= '<div style="background:#f1f5f9;padding:60px;text-align:center;border-radius:6px;color:#94a3b8">Gambar akan muncul setelah di-upload</div>';
                                                }
                                            } else {
                                                $html .= '<div style="background:#f1f5f9;padding:60px;text-align:center;border-radius:6px;color:#94a3b8">Upload gambar untuk melihat preview</div>';
                                            }
                                            
                                            // Info section
                                            $infoTitle = $firstTab['info_title'] ?? 'Extra Info About Property';
                                            $infoDesc = $firstTab['info_description'] ?? 'Lorem ipsum dolor sit amet...';
                                            $buttonText = $firstTab['button_text'] ?? 'Schedule a visit';
                                            
                                            $html .= '<div>';
                                            $html .= '<h4 style="margin:0 0 8px 0;font-size:16px;font-weight:bold;color:#1e1e1e">' . e($infoTitle) . '</h4>';
                                            $html .= '<p style="margin:0 0 12px 0;font-size:14px;color:#64748b;line-height:1.6">' . e(substr($infoDesc, 0, 100)) . (strlen($infoDesc) > 100 ? '...' : '') . '</p>';
                                            $html .= '<div style="padding:8px 16px;background:#1e1e1e;color:#fff;border-radius:6px;display:inline-block;font-size:14px">' . e($buttonText) . '</div>';
                                            $html .= '</div>';
                                            
                                            $html .= '</div>';
                                            $html .= '</div>';
                                        }
                                    } else {
                                        $html .= '<div style="color:#999;font-size:12px;padding:40px;text-align:center;background:#f1f5f9;border-radius:8px">Tambahkan tab untuk melihat preview</div>';
                                    }
                                    
                                    $html .= '</div>';
                                    
                                    return new \Illuminate\Support\HtmlString($html);
                                })
                                ->columnSpanFull(),
                        ]),
                ])
                ->columnSpanFull()
                ->contained(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('brand_type')
                    ->label('Tipe Brand')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'text' => 'info',
                        'logo' => 'success',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('brand_text')
                    ->label('Teks Brand'),
                Tables\Columns\ImageColumn::make('brand_logo_path')
                    ->label('Logo')
                    ->disk('public'),
                Tables\Columns\TextColumn::make('topbar_items_count')
                    ->label('Jumlah Item Topbar')
                    ->getStateUsing(function ($record) {
                        $items = $record->topbar_items;
                        if (is_null($items) || empty($items)) {
                            return 0;
                        }
                        if (is_string($items)) {
                            $decoded = json_decode($items, true);
                            return is_array($decoded) ? count($decoded) : 0;
                        }
                        return is_array($items) ? count($items) : 0;
                    })
                    ->suffix(' item'),
                Tables\Columns\TextColumn::make('navbar_items_count')
                    ->label('Jumlah Menu Navbar')
                    ->getStateUsing(function ($record) {
                        $items = $record->navbar_items;
                        if (is_null($items) || empty($items)) {
                            return 0;
                        }
                        if (is_string($items)) {
                            $decoded = json_decode($items, true);
                            return is_array($decoded) ? count($decoded) : 0;
                        }
                        return is_array($items) ? count($items) : 0;
                    })
                    ->suffix(' menu'),
                Tables\Columns\TextColumn::make('carousel_slides_count')
                    ->label('Jumlah Slide Carousel')
                    ->getStateUsing(function ($record) {
                        $slides = $record->carousel_slides;
                        if (is_null($slides) || empty($slides)) {
                            return 0;
                        }
                        if (is_string($slides)) {
                            $decoded = json_decode($slides, true);
                            return is_array($decoded) ? count($decoded) : 0;
                        }
                        return is_array($slides) ? count($slides) : 0;
                    })
                    ->suffix(' slide'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->defaultSort('id');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSiteSettings::route('/'),
            'create' => Pages\CreateSiteSetting::route('/create'),
            'edit' => Pages\EditSiteSetting::route('/{record}/edit'),
        ];
    }

    public static function canCreate(): bool
    {
        return SiteSetting::count() === 0;
    }

    protected static function renderImagePreview(mixed $value, string $emptyText, int $maxWidth = 400): HtmlString
    {
        try {
            // 1) TemporaryUploadedFile object (file baru yang di-upload)
            if ($value instanceof TemporaryUploadedFile) {
                $url = $value->temporaryUrl();
                return new HtmlString(
                    '<div style="margin-top:8px;">' .
                    '<img src="' . e($url) . '" alt="Preview" style="width:100%;max-width:' . $maxWidth . 'px;border-radius:10px;border:1px solid rgba(148,163,184,0.35);object-fit:cover;box-shadow:0 2px 8px rgba(0,0,0,0.1);">' .
                    '</div>'
                );
            }

            // 2) String livewire-file (file yang sedang di-upload via Livewire)
            if (is_string($value) && str_starts_with($value, 'livewire-file:')) {
                try {
                    $file = TemporaryUploadedFile::unserializeFromLivewireRequest($value);
                    $url = $file->temporaryUrl();
                    return new HtmlString(
                        '<div style="margin-top:8px;">' .
                        '<img src="' . e($url) . '" alt="Preview" style="width:100%;max-width:' . $maxWidth . 'px;border-radius:10px;border:1px solid rgba(148,163,184,0.35);object-fit:cover;box-shadow:0 2px 8px rgba(0,0,0,0.1);">' .
                        '</div>'
                    );
                } catch (\Throwable $e) {
                    // Fall through to string path handling
                }
            }

            // 3) Array (bisa dari FileUpload yang mengembalikan array)
            if (is_array($value)) {
                $value = $value[0] ?? null;
            }

            // 4) String path dari database (file yang sudah tersimpan)
            if (is_string($value) && $value !== '') {
                $path = ltrim(str_replace('\\', '/', $value), '/');
                // Hapus prefix 'storage/' jika ada (karena kita akan menambahkannya lagi)
                $path = preg_replace('#^storage/#', '', $path);
                // Pastikan path tidak kosong
                if ($path !== '') {
                    $url = asset('storage/' . $path);
                    // Verifikasi file ada di storage
                    if (Storage::disk('public')->exists($path)) {
                        return new HtmlString(
                            '<div style="margin-top:8px;">' .
                            '<img src="' . e($url) . '" alt="Preview" style="width:100%;max-width:' . $maxWidth . 'px;border-radius:10px;border:1px solid rgba(148,163,184,0.35);object-fit:cover;box-shadow:0 2px 8px rgba(0,0,0,0.1);">' .
                            '<div style="font-size:11px;color:#64748b;margin-top:4px;">Gambar saat ini</div>' .
                            '</div>'
                        );
                    } else {
                        // File tidak ditemukan, tapi tetap coba tampilkan URL-nya
                        return new HtmlString(
                            '<div style="margin-top:8px;">' .
                            '<img src="' . e($url) . '" alt="Preview" style="width:100%;max-width:' . $maxWidth . 'px;border-radius:10px;border:1px solid rgba(148,163,184,0.35);object-fit:cover;box-shadow:0 2px 8px rgba(0,0,0,0.1);" onerror="this.style.display=\'none\';this.nextElementSibling.style.display=\'block\';">' .
                            '<div style="display:none;color:#ef4444;font-size:12px;padding:8px;background:#fee2e2;border-radius:6px;">File tidak ditemukan di storage</div>' .
                            '</div>'
                        );
                    }
                }
            }
        } catch (\Throwable $e) {
            // Log error untuk debugging (opsional)
            // \Log::warning('Error rendering image preview: ' . $e->getMessage());
        }

        return new HtmlString('<div style="color:#94a3b8;font-size:12px;padding:12px;background:#f1f5f9;border-radius:6px;margin-top:8px;">' . e($emptyText) . '</div>');
    }
}
