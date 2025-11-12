<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PengambilanResource\Pages;
use App\Filament\Resources\PengambilanResource\RelationManagers;
use App\Models\Pengambilan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PengambilanResource extends Resource
{
    protected static ?string $model = Pengambilan::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('id')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('tanggal')
                    ->label('Tanggal')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('nama_cs')
                    ->label('Nama CS')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('nama_toko')
                    ->label('Nama Toko')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('nama_pemilik')
                    ->label('Nama Pemilik')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('nomor_kencleng')
                    ->label('Nomor Kencleng')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('perolehan')
                    ->label('Perolehan')
                    ->formatStateUsing(fn ($state) => 'Rp' . number_format($state, 0, ',', '.'))
                    ->sortable()
                    ->searchable(),                
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPengambilans::route('/'),
            'create' => Pages\CreatePengambilan::route('/create'),
            'edit' => Pages\EditPengambilan::route('/{record}/edit'),
        ];
    }
}
