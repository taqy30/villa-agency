<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PropertiesPageSettingResource\Pages;
use App\Filament\Resources\PropertiesPageSettingResource\RelationManagers;
use App\Models\PropertiesPageSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class PropertiesPageSettingResource extends Resource
{
    protected static ?string $model = PropertiesPageSetting::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo';
    protected static ?string $navigationLabel = 'Properties Page Settings';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Text Settings (Multi-Bahasa)')
                    ->description('Isi teks dalam bahasa Indonesia. Akan otomatis diterjemahkan di frontend saat user memilih bahasa English.')
                    ->schema([
                        Forms\Components\TextInput::make('breadcrumb_text_id')
                            ->label('Breadcrumb Text (Indonesia)')
                            ->placeholder('Beranda / Properti')
                            ->maxLength(255)
                            ->required()
                            ->helperText('Masukkan teks breadcrumb dalam bahasa Indonesia. Akan otomatis diterjemahkan di frontend.'),
                        Forms\Components\TextInput::make('title_text_id')
                            ->label('Title Text (Indonesia)')
                            ->placeholder('Properti')
                            ->maxLength(255)
                            ->required()
                            ->helperText('Masukkan judul dalam bahasa Indonesia. Akan otomatis diterjemahkan di frontend.'),
                    ])
                    ->columns(1),
                Forms\Components\Section::make('Background Image & Blur Settings')
                    ->description('Atur background image dan intensitas blur untuk halaman Properties listing')
                    ->schema([
                        Forms\Components\FileUpload::make('page_background_image')
                            ->label('Background Image')
                            ->image()
                            ->directory('properties-background')
                            ->disk('public')
                            ->visibility('public')
                            ->maxSize(10240)
                            ->imageEditor()
                            ->imagePreviewHeight('300')
                            ->previewable()
                            ->downloadable()
                            ->openable()
                            ->deleteUploadedFileUsing(fn (string $file) => Storage::disk('public')->delete($file))
                            ->helperText('Upload gambar background untuk halaman Properties listing. Maks 10MB. Disarankan ukuran 1920x600px atau lebih besar.')
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('page_background_blur')
                            ->label('Intensitas Blur (px)')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(20)
                            ->default(0)
                            ->suffix('px')
                            ->helperText('Atur intensitas blur untuk background properties page. Nilai 0 = tidak ada blur, 1-20 = tingkat blur (disarankan 5-10px).')
                            ->live()
                            ->columnSpanFull(),
                        Forms\Components\Placeholder::make('blur_preview')
                            ->label('Preview Blur Effect')
                            ->live()
                            ->content(function (Forms\Get $get) {
                                $blur = (int) ($get('page_background_blur') ?? 0);
                                $blur = max(0, min(20, $blur));
                                $image = $get('page_background_image');
                                
                                $html = '<div style="padding:16px;border:1px dashed #ddd;border-radius:6px;background:#f9f9f9">';
                                $html .= '<div style="position:relative;width:100%;height:200px;border-radius:8px;overflow:hidden;background:linear-gradient(135deg, #667eea 0%, #764ba2 100%);">';
                                
                                try {
                                    $bgUrl = null;
                                    if ($image instanceof TemporaryUploadedFile) {
                                        $bgUrl = $image->temporaryUrl();
                                    } elseif (is_string($image) && str_starts_with($image, 'livewire-file:')) {
                                        $temp = TemporaryUploadedFile::unserializeFromLivewireRequest($image);
                                        $bgUrl = $temp->temporaryUrl();
                                    } else {
                                        $imgPath = is_array($image) ? ($image[0] ?? null) : $image;
                                        if (is_string($imgPath) && $imgPath !== '') {
                                            $imgPath = ltrim(str_replace('\\', '/', $imgPath), '/');
                                            $imgPath = preg_replace('#^(?:storage|public)/#', '', $imgPath);
                                            $bgUrl = asset('storage/' . $imgPath);
                                        }
                                    }
                                    
                                    if ($bgUrl) {
                                        $html .= '<div style="position:absolute;top:0;left:0;right:0;bottom:0;background:url(\'' . e($bgUrl) . '\') center/cover;filter:blur(' . $blur . 'px);transform:scale(1.1);"></div>';
                                    } else {
                                        $html .= '<div style="position:absolute;top:0;left:0;right:0;bottom:0;background:url(\'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjQwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iNDAwIiBoZWlnaHQ9IjQwMCIgZmlsbD0iIzY2N2VlYSIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iNDgiIGZpbGw9IndoaXRlIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBkeT0iLjNlbSI+UHJvcGVydHk8L3RleHQ+PC9zdmc+\') center/cover;filter:blur(' . $blur . 'px);transform:scale(1.1);"></div>';
                                    }
                                } catch (\Throwable $e) {
                                    $html .= '<div style="position:absolute;top:0;left:0;right:0;bottom:0;background:url(\'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjQwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iNDAwIiBoZWlnaHQ9IjQwMCIgZmlsbD0iIzY2N2VlYSIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iNDgiIGZpbGw9IndoaXRlIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBkeT0iLjNlbSI+UHJvcGVydHk8L3RleHQ+PC9zdmc+\') center/cover;filter:blur(' . $blur . 'px);transform:scale(1.1);"></div>';
                                }
                                
                                $html .= '<div style="position:relative;z-index:1;padding:20px;color:#fff;text-align:center;height:100%;display:flex;align-items:center;justify-content:center;flex-direction:column;background:rgba(0,0,0,0.3);backdrop-filter:blur(' . ($blur > 0 ? $blur : 0) . 'px);">';
                                $html .= '<div style="font-size:24px;font-weight:bold;margin-bottom:8px">Properties</div>';
                                $html .= '<div style="font-size:14px;opacity:0.9">Blur: ' . $blur . 'px</div>';
                                $html .= '</div>';
                                $html .= '</div>';
                                $html .= '<div style="margin-top:12px;font-size:12px;color:#64748b">Ini adalah preview efek blur yang akan diterapkan pada background properties page</div>';
                                $html .= '</div>';
                                
                                return new HtmlString($html);
                            })
                            ->columnSpanFull(),
                    ])
                    ->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('breadcrumb_text')
                    ->label('Breadcrumb')
                    ->searchable(),
                Tables\Columns\TextColumn::make('title_text')
                    ->label('Title')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('page_background_image')
                    ->label('Background Image')
                    ->disk('public'),
                Tables\Columns\TextColumn::make('page_background_blur')
                    ->label('Blur (px)')
                    ->numeric()
                    ->suffix(' px'),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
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
            ]);
    }

    public static function canCreate(): bool
    {
        return PropertiesPageSetting::count() === 0;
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
            'index' => Pages\ListPropertiesPageSettings::route('/'),
            'create' => Pages\CreatePropertiesPageSetting::route('/create'),
            'edit' => Pages\EditPropertiesPageSetting::route('/{record}/edit'),
        ];
    }
}
