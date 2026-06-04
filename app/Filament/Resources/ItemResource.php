<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ItemResource\Pages;
use App\Models\Item;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ItemResource extends Resource
{
    protected static ?string $model = Item::class;

    protected static ?string $navigationIcon = 'heroicon-o-device-phone-mobile';
    protected static ?string $navigationLabel = 'Katalog Barang';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->label('Nama Barang')
                    ->maxLength(255),
                    
                Forms\Components\Select::make('category')
                    ->options([
                        'iphone' => 'iPhone',
                        'ps' => 'PlayStation',
                        'kamera' => 'Kamera',
                    ])
                    ->required()
                    ->label('Kategori'),

                Forms\Components\TextInput::make('rental_price_per_day')
                    ->required()
                    ->numeric()
                    ->prefix('Rp')
                    ->label('Harga Sewa / Hari'),

                Forms\Components\TextInput::make('deposit_amount')
                    ->required()
                    ->numeric()
                    ->prefix('Rp')
                    ->label('Uang Deposit (Jaminan)'),

                Forms\Components\TextInput::make('stock')
                    ->required()
                    ->numeric()
                    ->default(1)
                    ->label('Stok Barang'),

                Forms\Components\FileUpload::make('image')
                    ->image()
                    ->directory('items') // Foto akan otomatis masuk ke storage/app/public/items
                    ->label('Foto Barang'),

                Forms\Components\Textarea::make('description')
                    ->required()
                    ->columnSpanFull()
                    ->label('Deskripsi Barang'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('Foto'),
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->label('Nama Barang'),
                Tables\Columns\TextColumn::make('category')
                    ->searchable()
                    ->label('Kategori'),
                Tables\Columns\TextColumn::make('rental_price_per_day')
                    ->money('IDR')
                    ->sortable()
                    ->label('Harga Sewa'),
                Tables\Columns\TextColumn::make('deposit_amount')
                    ->money('IDR')
                    ->sortable()
                    ->label('Deposit'),
                Tables\Columns\TextColumn::make('stock')
                    ->numeric()
                    ->sortable()
                    ->label('Stok'),
            ])
            ->filters([
                //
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

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListItems::route('/'),
            'create' => Pages\CreateItem::route('/create'),
            'edit' => Pages\EditItem::route('/{record}/edit'),
        ];
    }
}