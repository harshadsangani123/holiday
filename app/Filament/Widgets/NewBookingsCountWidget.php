<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class NewBookingsCountWidget extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('New Bookings', Booking::where('status', 'new')->count())
                ->description('Bookings awaiting confirmation')
                ->descriptionIcon('heroicon-o-calendar')
                ->color('warning'),
        ];
    }
}

