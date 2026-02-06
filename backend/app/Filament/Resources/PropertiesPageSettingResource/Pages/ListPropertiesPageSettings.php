<?php

namespace App\Filament\Resources\PropertiesPageSettingResource\Pages;

use App\Filament\Resources\PropertiesPageSettingResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPropertiesPageSettings extends ListRecords
{
    protected static string $resource = PropertiesPageSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
