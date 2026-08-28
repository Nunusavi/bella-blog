<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RegistrationResource\Pages;
use App\Models\Registration;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class RegistrationResource extends Resource
{
    protected static ?string $model = Registration::class;
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?string $navigationGroup = 'Submissions';
    protected static ?int $navigationSort = 2;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('name')->disabled(),
            TextInput::make('email')->disabled(),
            TextInput::make('phone')->disabled(),
            TextInput::make('course')->disabled(),
            Textarea::make('message')->disabled()->columnSpanFull(),
            TextInput::make('ip')->disabled(),
            TextInput::make('submitted_at')->disabled(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('email')->searchable(),
                TextColumn::make('phone'),
                TextColumn::make('course')->badge()->sortable(),
                IconColumn::make('photo_path')
                    ->label('Photo')
                    ->boolean()
                    ->trueIcon('heroicon-o-photo')
                    ->falseIcon('heroicon-o-x-mark'),
                IconColumn::make('id_document_path')
                    ->label('ID')
                    ->boolean()
                    ->trueIcon('heroicon-o-identification')
                    ->falseIcon('heroicon-o-x-mark'),
                TextColumn::make('submitted_at')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('course')
                    ->options(fn () => Registration::distinct()->pluck('course', 'course')->toArray()),
            ])
            ->actions([
                ViewAction::make(),
                Action::make('download_files')
                    ->label('Files')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->url(fn (Registration $record) => route('admin.registration.files', $record))
                    ->openUrlInNewTab()
                    ->visible(fn (Registration $record) => $record->hasPhoto() || $record->hasIdDocument()),
            ])
            ->headerActions([
                Action::make('export_csv')
                    ->label('Export CSV')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->url(route('admin.export.registrations'))
                    ->openUrlInNewTab(),
            ])
            ->defaultSort('submitted_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRegistrations::route('/'),
        ];
    }
}
