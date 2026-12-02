<?php

namespace App\Filament\Desk;

use App\Filament\Desk\PujaListResource\Pages;
use App\Models\PujaList;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PujaListResource extends Resource
{
    protected static ?string $model = PujaList::class;

    protected static ?string $navigationIcon = 'heroicon-o-queue-list';

    protected static ?string $navigationLabel = 'Puja';

    protected static ?string $modelLabel = 'Puja Checklist';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('puja_name')->label('Puja')->required()->maxLength(180),
                Forms\Components\DatePicker::make('offered_on')->label('Offered'),
                Forms\Components\TextInput::make('thali_items')->label('Thali')->required()->maxLength(180),
                Forms\Components\TextInput::make('leader_name')->label('Leader')->required()->maxLength(180),
                Forms\Components\Toggle::make('sankalpa')->label('Sankalpa spoken'),
                Forms\Components\Toggle::make('home')->label('At home'),
                Forms\Components\Textarea::make('steps')->label('Steps')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('puja_name')->label('Puja')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('offered_on')->label('Offered')->date()->sortable(),
                Tables\Columns\TextColumn::make('thali_items')->label('Thali')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('leader_name')->label('Leader')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('sankalpa')->label('Sankalpa spoken')->boolean(),
                Tables\Columns\IconColumn::make('home')->label('At home')->boolean(),
                Tables\Columns\TextColumn::make('steps')->label('Steps')->limit(40)->toggleable(),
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
