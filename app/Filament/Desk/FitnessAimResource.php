<?php

namespace App\Filament\Desk;

use App\Filament\Desk\FitnessAimResource\Pages;
use App\Models\FitnessAim;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FitnessAimResource extends Resource
{
    protected static ?string $model = FitnessAim::class;

    protected static ?string $navigationIcon = 'heroicon-o-flag';

    protected static ?string $navigationLabel = 'Aims';

    protected static ?string $modelLabel = 'Fitness Goals';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('aim')->label('Aim')->required()->maxLength(180),
                Forms\Components\TextInput::make('measure')->label('Measure')->required()->maxLength(180),
                Forms\Components\TextInput::make('target')->label('Target')->required()->maxLength(180),
                Forms\Components\DatePicker::make('by_date')->label('By'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('aim')->label('Aim')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('measure')->label('Measure')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('target')->label('Target')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('by_date')->label('By')->date()->sortable(),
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
