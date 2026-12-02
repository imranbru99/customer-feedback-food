<?php

namespace App\Filament\Books;

use App\Filament\Books\CustomerFeedbackFoodPartyResource\Pages;
use App\Models\CustomerFeedbackFoodParty;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CustomerFeedbackFoodPartyResource extends Resource
{
    protected static ?string $model = CustomerFeedbackFoodParty::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Accounts · Customer Feedback Food';

    protected static ?string $modelLabel = 'Accounts · Customer Feedback Food';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('guest_name')->label('Guest')->required()->maxLength(180),
                Forms\Components\TextInput::make('favourite_dish')->label('Favourite dish')->required()->maxLength(180),
                Forms\Components\TextInput::make('cover_count')->label('Usual covers')->numeric(),
                Forms\Components\Toggle::make('house_account')->label('House account'),
                Forms\Components\TextInput::make('owner_name')->label('Owner')->required()->maxLength(180),
                Forms\Components\TextInput::make('external_ref')->label('External reference')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('guest_name')->label('Guest')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('favourite_dish')->label('Favourite dish')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('cover_count')->label('Usual covers')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('house_account')->label('House account')->boolean(),
                Tables\Columns\TextColumn::make('owner_name')->label('Owner')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('external_ref')->label('External reference')->searchable()->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
