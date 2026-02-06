<?php

namespace App\Filament\Widgets;

use App\Models\ActivityLog;
use App\Models\Property;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 1;
    
    protected function getStats(): array
    {
        // Hitung Total Users dari tabel users
        $totalUsers = User::count();
        
        // Hitung Total Properties dari tabel properties
        $totalProperties = Property::count();
        
        // Hitung Total Activity Logs dari tabel activity_logs
        $totalActivityLogs = ActivityLog::count();
        
        return [
            Stat::make('Total Users', $totalUsers)
                ->description('Jumlah pengguna terdaftar')
                ->descriptionIcon('heroicon-m-users')
                ->color('warning')
                ->chart([7, 3, 4, 5, 6, 3, 5]),
            
            Stat::make('Total Properties', $totalProperties)
                ->description('Jumlah properti tersedia')
                ->descriptionIcon('heroicon-m-home')
                ->color('success')
                ->chart([3, 2, 4, 3, 4, 5, 3]),
            
            Stat::make('Activity Logs', $totalActivityLogs)
                ->description('Total aktivitas tercatat')
                ->descriptionIcon('heroicon-m-clipboard-document-list')
                ->color('gray')
                ->chart([5, 4, 6, 5, 7, 6, 8]),
        ];
    }
}

