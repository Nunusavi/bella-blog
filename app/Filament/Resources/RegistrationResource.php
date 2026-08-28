<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RegistrationResource\Pages;
use App\Models\Registration;
use Filament\Forms\Components\Section;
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
            Section::make('Personal Details')->schema([
                TextInput::make('name')->disabled(),
                TextInput::make('email')->disabled(),
                TextInput::make('phone')->disabled(),
                TextInput::make('dob')->label('Date of Birth')->disabled(),
                TextInput::make('gender')->disabled(),
                TextInput::make('nationality')->disabled(),
            ])->columns(2),

            Section::make('Education')->schema([
                TextInput::make('previous_education')->label('Previous Education')->disabled(),
                TextInput::make('institution')->disabled(),
                TextInput::make('graduation_year')->label('Graduation Year')->disabled(),
                TextInput::make('major')->disabled(),
            ])->columns(2),

            Section::make('Program')->schema([
                TextInput::make('course')->label('Program Applied')->disabled(),
                TextInput::make('schedule')->disabled(),
                TextInput::make('fyda_id')->label('FYDA ID')->disabled(),
                Textarea::make('message')->label('Goals / Message')->disabled()->columnSpanFull(),
            ])->columns(2),

            Section::make('Submission')->schema([
                TextInput::make('ip')->disabled(),
                TextInput::make('submitted_at')->disabled(),
            ])->columns(2),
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
                TextColumn::make('schedule')->placeholder('—'),
                IconColumn::make('photo_path')
                    ->label('Photo')
                    ->boolean()
                    ->trueIcon('heroicon-o-photo')
                    ->falseIcon('heroicon-o-x-mark'),
                IconColumn::make('id_front_path')
                    ->label('ID Front')
                    ->boolean()
                    ->trueIcon('heroicon-o-identification')
                    ->falseIcon('heroicon-o-x-mark'),
                IconColumn::make('id_back_path')
                    ->label('ID Back')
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
                    ->visible(fn (Registration $record) => $record->hasIdDocument() || $record->hasPhoto()),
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
