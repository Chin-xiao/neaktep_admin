<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Pages\Dashboard\Concerns\HasFiltersForm;
use Illuminate\Support\Facades\DB;

class Dashboard extends BaseDashboard
{
    use HasFiltersForm;

    protected static string $view = 'filament.pages.dashboard';

    public function filtersForm(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Global Analytics Filters')
                    ->schema([
                        Select::make('view_type')
                            ->label('Filter Mode')
                            ->options([
                                'month' => 'Show Full Year (By Month)',
                                'day' => 'Show Specific Month (By Day)',
                            ])
                            ->default('day')
                            ->selectablePlaceholder(false)
                            ->live(),

                        Select::make('active_month')
                            ->label('Select Month')
                            ->options([
                                '01' => 'January', '02' => 'February', '03' => 'March',
                                '04' => 'April', '05' => 'May', '06' => 'June',
                                '07' => 'July', '08' => 'August', '09' => 'September',
                                '10' => 'October', '11' => 'November', '12' => 'December',
                            ])
                            ->default(now()->format('m'))
                            ->visible(fn ($get) => $get('view_type') === 'day')
                            ->live(),
                    ])
                    ->columns(2)
                    ->compact(),
            ]);
    }

    public function getSystemStatus(): array
    {
        try {
            DB::connection()->getPdo();
            return ['label' => 'SYSTEMS ONLINE', 'color' => 'emerald', 'pulse' => true];
        } catch (\Exception $e) {
            return ['label' => 'SYSTEM OFFLINE', 'color' => 'rose', 'pulse' => false];
        }
    }
}
