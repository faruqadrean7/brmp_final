<?php

// 13. GejalaResource.php
namespace App\Filament\Resources;

use App\Filament\Resources\GejalaResource\Pages;
use App\Models\Gejala;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class GejalaResource extends Resource
{
    protected static ?string $model = Gejala::class;
    protected static ?string $navigationIcon = 'heroicon-o-exclamation-triangle';
    protected static ?string $navigationGroup = 'Diagnosis';
    protected static ?string $navigationLabel = 'Gejala';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Textarea::make('deskripsi')
                    ->required()
                    ->rows(3)
                    ->columnSpanFull(),
                
                Forms\Components\Select::make('bagian_tanaman')
                    ->options([
                        'akar' => 'Akar',
                        'batang' => 'Batang',
                        'daun' => 'Daun',
                        'polong' => 'Polong',
                    ])
                    ->label('Bagian Tanaman'),
                
                Forms\Components\Section::make('Organisme Terkait')
                    ->schema([
                        Forms\Components\Select::make('organisme')
                            ->relationship('organisme', 'nama_opt')
                            ->multiple()
                            ->searchable()
                            ->preload(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('deskripsi')
                    ->limit(50)
                    ->searchable()
                    ->sortable(),
                Tables\Columns\BadgeColumn::make('bagian_tanaman')
                    ->colors([
                        'primary' => 'akar',
                        'success' => 'batang',
                        'warning' => 'daun',
                        'danger' => 'polong',
                    ]),
                Tables\Columns\TextColumn::make('organisme_count')
                    ->counts('organisme')
                    ->label('Jumlah OPT'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('bagian_tanaman')
                    ->options([
                        'akar' => 'Akar',
                        'batang' => 'Batang',
                        'daun' => 'Daun',
                        'polong' => 'Polong',
                    ]),
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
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
            'index' => Pages\ListGejalas::route('/'),
            'create' => Pages\CreateGejala::route('/create'),
            'edit' => Pages\EditGejala::route('/{record}/edit'),
        ];
    }
}
