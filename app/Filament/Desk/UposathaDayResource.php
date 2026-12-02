<?php

namespace App\Filament\Desk;

use App\Filament\Desk\UposathaDayResource\Pages;
use App\Models\UposathaDay;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class UposathaDayResource extends Resource
{
    protected static ?string $model = UposathaDay::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationLabel = 'Calendar';

    protected static ?string $modelLabel = 'Buddhist Calendar';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('observance')->label('Observance')->required()->maxLength(180),
                Forms\Components\DatePicker::make('falls_on')->label('Date'),
                Forms\Components\Select::make('tradition')->label('Tradition')->options(['theravada' => 'Theravada', 'mahayana' => 'Mahayana', 'vajrayana' => 'Vajrayana'])->required(),
                Forms\Components\Toggle::make('gather')->label('Group gathers'),
                Forms\Components\TextInput::make('country')->label('Country note')->required()->maxLength(180),
                Forms\Components\TextInput::make('lunar_label')->label('Lunar label')->required()->maxLength(180),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('observance')->label('Observance')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('falls_on')->label('Date')->date()->sortable(),
                Tables\Columns\TextColumn::make('tradition')->label('Tradition')->badge()->searchable(),
                Tables\Columns\IconColumn::make('gather')->label('Group gathers')->boolean(),
                Tables\Columns\TextColumn::make('country')->label('Country note')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('lunar_label')->label('Lunar label')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('note')->label('Note')->limit(40)->toggleable(),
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
