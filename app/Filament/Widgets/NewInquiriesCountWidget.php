<?php

namespace App\Filament\Widgets;

use App\Models\Inquiry;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class NewInquiriesCountWidget extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('New Inquiries', Inquiry::where('created_at', '>=', now()->subDays(7))->count())
                ->description('Inquiries from last 7 days')
                ->descriptionIcon('heroicon-o-envelope')
                ->color('info'),
        ];
    }
}

