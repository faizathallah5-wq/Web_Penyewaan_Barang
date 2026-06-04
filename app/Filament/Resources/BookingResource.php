<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BookingResource\Pages;
use App\Models\Booking;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BookingResource extends Resource
{
    protected static ?string $model = Booking::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';
    protected static ?string $navigationLabel = 'Data Booking';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required()
                    ->label('Penyewa'),

                Forms\Components\Select::make('item_id')
                    ->relationship('item', 'name')
                    ->required()
                    ->label('Barang yang Disewa'),

                Forms\Components\DatePicker::make('start_date')
                    ->required()
                    ->label('Tanggal Mulai'),

                Forms\Components\DatePicker::make('end_date')
                    ->required()
                    ->label('Tanggal Selesai'),

                Forms\Components\TextInput::make('total_rent_price')
                    ->required()
                    ->numeric()
                    ->prefix('Rp')
                    ->label('Total Harga Sewa'),

                Forms\Components\TextInput::make('dp_amount')
                    ->required()
                    ->numeric()
                    ->prefix('Rp')
                    ->label('Jumlah DP (50%)'),

                Forms\Components\TextInput::make('deposit_amount')
                    ->required()
                    ->numeric()
                    ->prefix('Rp')
                    ->label('Uang Jaminan (Deposit)'),

                Forms\Components\Select::make('status')
                    ->options([
                        'pending' => 'Pending (Menunggu Pembayaran)',
                        'active' => 'Active (Barang Sedang Disewa)',
                        'returned' => 'Returned (Barang Dikembalikan)',
                        'completed' => 'Completed (Sewa Selesai)',
                    ])
                    ->required()
                    ->label('Status Pesanan'),

                Forms\Components\Section::make('Informasi Pembayaran')
                    ->schema([
                        Forms\Components\FileUpload::make('payment.payment_proof')
                            ->label('Bukti Transfer')
                            ->image()
                            ->disabled()
                            ->disk('public'),
                Forms\Components\FileUpload::make('payment.identity_card')
                            ->label('Foto KTP Pelanggan')
                            ->image()
                            ->disabled()
                            ->disk('public'),
                    ])
                    ->hidden(fn ($record) => !$record?->payment),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Penyewa')
                    ->searchable(),
                Tables\Columns\TextColumn::make('item.name')
                    ->label('Barang')
                    ->searchable(),
                Tables\Columns\TextColumn::make('start_date')
                    ->date()
                    ->sortable()
                    ->label('Mulai'),
                Tables\Columns\TextColumn::make('end_date')
                    ->date()
                    ->sortable()
                    ->label('Selesai'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'active' => 'success',
                        'returned' => 'info',
                        'completed' => 'gray',
                    })
                    ->label('Status'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\Action::make('set_active')
                        ->label('Verifikasi & Aktifkan')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->visible(fn ($record) => $record->status === 'pending')
                        ->requiresConfirmation()
                        ->modalHeading('Aktifkan Pesanan')
                        ->modalDescription('Apakah pembayaran sudah sesuai? Pesanan ini akan diubah statusnya menjadi Aktif.')
                        ->action(fn ($record) => $record->update(['status' => 'active'])),
                        
                    // Tombol Terima Pengembalian
                    Tables\Actions\Action::make('set_completed')
                        ->label('Terima Pengembalian')
                        ->icon('heroicon-o-arrow-uturn-down')
                        ->color('info')
                        ->visible(fn ($record) => $record->status === 'active')
                        ->form([
                            Forms\Components\DatePicker::make('return_date')
                                ->label('Tanggal Realisasi Dikembalikan')
                                ->default(now())
                                ->required(),
                                
                            Forms\Components\TextInput::make('late_fee')
                                ->label('Total Denda Keterlambatan / Kerusakan')
                                ->numeric()
                                ->prefix('Rp')
                                ->default(0)
                                ->required(),
                                
                            Forms\Components\Toggle::make('is_deposit_returned')
                                ->label('Uang Jaminan (Deposit) Sudah Dikembalikan ke Pelanggan?')
                                ->default(true),
                                
                            Forms\Components\Textarea::make('condition_notes')
                                ->label('Catatan Kondisi Barang (Opsional)')
                                ->placeholder('Misal: Kondisi mulus, kelengkapan sesuai...'),
                        ])
                        ->action(function ($record, array $data) {
                            // Simpan data pengembalian ke database sekaligus ubah status
                            $record->update([
                                'status' => 'completed',
                                'return_date' => $data['return_date'],
                                'late_fee' => $data['late_fee'],
                                'is_deposit_returned' => $data['is_deposit_returned'],
                                'condition_notes' => $data['condition_notes'],
                            ]);
                        })
                        ->modalHeading('Proses Pengembalian Barang')
                        ->modalDescription('Pastikan untuk mengecek kondisi barang dan menyelesaikan tagihan denda (jika ada) sebelum menutup pesanan ini.')
                        ->modalSubmitActionLabel('Selesaikan Pesanan'),

                    // Tombol Cetak Invoice
                    Tables\Actions\Action::make('print_invoice')
                        ->label('Cetak Struk')
                        ->icon('heroicon-o-printer')
                        ->color('gray')
                        ->url(fn ($record) => route('invoice.print', $record->id))
                        ->openUrlInNewTab(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBookings::route('/'),
            'create' => Pages\CreateBooking::route('/create'),
            'edit' => Pages\EditBooking::route('/{record}/edit'),
        ];
    }
}