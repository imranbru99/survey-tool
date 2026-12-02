<?php

namespace App\Filament\Desk;

use App\Filament\Desk\SurveyQuestionResource\Pages;
use App\Models\SurveyQuestion;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SurveyQuestionResource extends Resource
{
    protected static ?string $model = SurveyQuestion::class;

    protected static ?string $navigationIcon = 'heroicon-o-question-mark-circle';

    protected static ?string $navigationLabel = 'Surveys';

    protected static ?string $modelLabel = 'Survey Tool';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('survey')->label('Survey')->required()->maxLength(180),
                Forms\Components\TextInput::make('question')->label('Question')->required()->maxLength(180),
                Forms\Components\TextInput::make('scale')->label('Scale')->required()->maxLength(180),
                Forms\Components\Toggle::make('live')->label('Live'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('survey')->label('Survey')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('question')->label('Question')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('scale')->label('Scale')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('live')->label('Live')->boolean(),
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
