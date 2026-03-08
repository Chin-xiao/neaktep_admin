<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\RelationManagers;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('email')
                    ->email()
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('password')
                    ->password()
                    ->required(fn (string $context): bool => $context === 'create')
                    ->dehydrated(fn (?string $state) => filled($state))
                    ->maxLength(255),
                Forms\Components\FileUpload::make('avatar')
                    ->image()
                    ->directory('avatars')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('avatar')
                    ->circular()
                    ->defaultImageUrl(fn ($record) => 'https://ui-avatars.com/api/?name=' . urlencode($record->name) . '&color=FFFFFF&background=09090b'),
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable()
                    ->copyable(),
                Tables\Columns\TextColumn::make('bookings_count')
                    ->counts('bookings')
                    ->label('Total Bookings')
                    ->sortable(),
                Tables\Columns\TextColumn::make('pending_bookings_count')
                    ->counts([
                        'bookings' => fn (Builder $query) => $query->where('status', 'pending'),
                    ])
                    ->label('Pending Bookings')
                    ->badge()
                    ->color('warning'),
                Tables\Columns\TextColumn::make('completed_bookings_count')
                    ->counts([
                        'bookings' => fn (Builder $query) => $query->where('status', 'booked'),
                    ])
                    ->label('Completed Bookings')
                    ->badge()
                    ->color('success'),
                Tables\Columns\TextColumn::make('cancelled_bookings_count')
                    ->counts([
                        'bookings' => fn (Builder $query) => $query->where('status', 'cancelled'),
                    ])
                    ->label('Cancelled Bookings')
                    ->badge()
                    ->color('danger'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Joined At')
                    ->dateTime('M d, Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('send_notification')
                    ->label('Send Notification')
                    ->icon('heroicon-o-bell')
                    ->color('info')
                    ->form([
                        Forms\Components\TextInput::make('title')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Textarea::make('message')
                            ->required()
                            ->maxLength(500),
                    ])
                    ->action(function (User $record, array $data) {
                        if (!$record->fcm_token) {
                            \Filament\Notifications\Notification::make()
                                ->title('User has no device token')
                                ->danger()
                                ->send();
                            return;
                        }

                        try {
                            $messaging = app('firebase.messaging');
                            $message = \Kreait\Firebase\Messaging\CloudMessage::withTarget('token', $record->fcm_token)
                                ->withNotification(\Kreait\Firebase\Messaging\Notification::create($data['title'], $data['message']))
                                ->withData([
                                    'type' => 'manual_alert'
                                ]);

                            $messaging->send($message);

                            \Filament\Notifications\Notification::make()
                                ->title('Notification Sent Successfully!')
                                ->success()
                                ->send();
                        } catch (\Exception $e) {
                            \Filament\Notifications\Notification::make()
                                ->title('Failed to send notification: ' . $e->getMessage())
                                ->danger()
                                ->send();
                        }
                    })
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\BookingsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('email', '!=', 'sokhengofficial321@gmail.com');
    }
}
