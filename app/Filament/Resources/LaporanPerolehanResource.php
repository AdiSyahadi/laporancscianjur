<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LaporanPerolehanResource\Pages;
use App\Models\LaporanPerolehan;
use App\Models\CustomerService;
use App\Models\DaftarDonatur;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;

class LaporanPerolehanResource extends Resource
{
    protected static ?string $model = LaporanPerolehan::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'REALTIME LAPORAN';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Grid::make(3)->schema([
                    Forms\Components\DatePicker::make('tanggal')
                        ->label('Tanggal')
                        ->required()
                        ->default(now()),

                    Forms\Components\Select::make('tim')
                        ->label('Tim')
                        ->options(CustomerService::query()->pluck('team', 'team'))
                        ->required(),

                    Forms\Components\Select::make('nama_cs')
                        ->label('Nama CS')
                        ->options(CustomerService::query()->pluck('name', 'name'))
                        ->required(),

                    Forms\Components\Select::make('perolehan_jam')
                        ->label('Perolehan Jam')
                        ->options([
                            '07.00-08.00 WIB' => '07.00-08.00 WIB',
                            '08.00-09.00 WIB' => '08.00-09.00 WIB',
                            '09.00-10.00 WIB' => '09.00-10.00 WIB',
                            '10.00-11.00 WIB' => '10.00-11.00 WIB',
                            '11.00-12.00 WIB' => '11.00-12.00 WIB',
                            '12.00-13.00 WIB' => '12.00-13.00 WIB',
                            '13.00-14.00 WIB' => '13.00-14.00 WIB',
                            '14.00-15.00 WIB' => '14.00-15.00 WIB',
                            '15.00-16.00 WIB' => '15.00-16.00 WIB',
                            '16.00-17.00 WIB' => '16.00-24.00 WIB',
                        ])
                        ->required(),

                    Forms\Components\TextInput::make('jml_database')
                        ->label('Database yang digunakan')
                        ->numeric(),

                    Forms\Components\TextInput::make('jml_perolehan')
                        ->label('Jumlah Perolehan')
                        ->numeric()
                        ->prefix('Rp'),

                    Forms\Components\Section::make('DATA DONATUR')
                        ->schema([
                            Forms\Components\Grid::make(3)->schema([
                                Forms\Components\TextInput::make('no_hp')
                                    ->label('Nomor HP')
                                    ->tel()
                                    ->debounce(500)
                                    ->reactive()
                                    ->afterStateUpdated(function ($state, callable $set) {
                                        $donatur = DaftarDonatur::where('no_hp', $state)->first();

                                        if ($donatur) {
                                            $set('nama_donatur', $donatur->nama_donatur);
                                            $set('jenis_kelamin', $donatur->jenis_kelamin);
                                            $set('email', $donatur->email);
                                            $set('alamat', $donatur->alamat);
                                            $set('sosmed_account', $donatur->sosmed_account);
                                            $set('program', $donatur->program);
                                            $set('channel', $donatur->channel);
                                            $set('fundraiser', $donatur->fundraiser);
                                            $set('kat_donatur', $donatur->kat_donatur);
                                            $set('did', $donatur->did);
                                        } else {
                                            $set('nama_donatur', '');
                                            $set('jenis_kelamin', '');
                                            $set('email', '');
                                            $set('alamat', '');
                                            $set('sosmed_account', '');
                                            $set('program', '');
                                            $set('channel', '');
                                            $set('fundraiser', '');
                                            $set('kat_donatur', '');
                                            $set('did', '');
                                        }
                                    }),

                                Forms\Components\TextInput::make('nama_donatur')
                                    ->label('Nama Donatur'),

                                Forms\Components\TextInput::make('did')
                                    ->label('DID'),
                            ]),
                        ]),

                    Forms\Components\Section::make('Pilih Rekening')
                        ->schema([
                            Forms\Components\Grid::make(3)->schema([
                                Forms\Components\Select::make('wakaf')
                                    ->label('Rekening Wakaf')
                                    ->options([
                                        'TUNAI' => 'TUNAI',
                                        'BSI 7268612418' => 'BSI 7268612418',
                                        'BSI-7512222158' => 'BSI-7512222158',
                                        'BSI-7215768974' => 'BSI-7215768974',
                                        'BSI-7240893813' => 'BSI-7240893813',
                                        'BSI-7266115867' => 'BSI-7266115867',
                                        'MUAMALAT-1410036014' => 'MUAMALAT-1410036014',
                                        'MUAMALAT-1430006039' => 'MUAMALAT-1430006039',
                                    ]),

                                Forms\Components\Select::make('nama_produk')
                                    ->label('Infaq')
                                    ->options([
                                        'TUNAI' => 'TUNAI',
                                        'AL BAHJAH PEDULI 7266272655' => 'AL BAHJAH PEDULI 7266272655',
                                        'MAULID 7251963309' => 'MAULID 7251963309',
                                        'BSI 751 4444 425' => 'BSI 751 4444 425',
                                        'BSI 751 444 8889' => 'BSI 751 444 8889',
                                        'BSI 751 2222 069' => 'BSI 751 2222 069',
                                        'BSI 751 444 5561' => 'BSI 751 444 5561',
                                    ]),

                                Forms\Components\Select::make('zakat')
                                    ->label('Rekening Zakat')
                                    ->options([
                                        'TUNAI' => 'TUNAI',
                                        'BSI 751 444 2295' => 'BSI 751 444 2295',
                                    ]),
                            ]),
                        ]),

                    Forms\Components\Section::make('PILIH CROSS SELLING')
                        ->schema([
                            Forms\Components\Grid::make(1)->schema([
                                Forms\Components\Select::make('prg_cross_selling')
                                    ->label('Cross Selling')
                                    ->options([
                                        'Wakaf Quran' => 'Wakaf Quran',
                                        'Umroh/haji' => 'Umroh/haji',
                                        'Palestina' => 'Palestina',
                                    ]),
                            ]),
                        ]),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordUrl(null)
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('tanggal')
                    ->label('Tanggal')
                    ->date()
                    ->sortable(),

                Tables\Columns\TextColumn::make('tim')
                    ->label('Tim')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('did')
                    ->label('DID')
                    ->sortable(),

                Tables\Columns\TextColumn::make('nama_cs')
                    ->label('Nama CS')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('perolehan_jam')
                    ->label('Perolehan Jam')
                    ->sortable(),

                Tables\Columns\TextColumn::make('jml_perolehan')
                    ->label('Jumlah Perolehan')
                    ->sortable()
                    ->searchable()
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.')),

                Tables\Columns\TextColumn::make('nama_donatur')
                    ->label('Nama Donatur')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('no_hp')
                    ->label('No HP')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('zakat')
                    ->label('Rekening Zakat')
                    ->sortable(),

                Tables\Columns\TextColumn::make('wakaf')
                    ->label('Rekening Wakaf')
                    ->sortable(),

                Tables\Columns\TextColumn::make('prg_cross_selling')
                    ->label('Program Cross Selling')
                    ->sortable(),

                Tables\Columns\TextColumn::make('nama_produk')
                    ->label('Rekening Infaq')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\Filter::make('tanggal')
                    ->form([
                        Forms\Components\DatePicker::make('start_date')
                            ->label('Tanggal Mulai'),
                        Forms\Components\DatePicker::make('end_date')
                            ->label('Tanggal Akhir'),
                    ])
                    ->query(function (Builder $query, array $data) {
                        if (!empty($data['start_date'])) {
                            $query->whereDate('tanggal', '>=', $data['start_date']);
                        }
                        if (!empty($data['end_date'])) {
                            $query->whereDate('tanggal', '<=', $data['end_date']);
                        }
                        return $query;
                    }),

                Tables\Filters\Filter::make('Jumlah Donasi')
                    ->form([
                        Forms\Components\Select::make('donasi_filter')
                            ->label('Jumlah Donasi')
                            ->options([
                                'lebih' => 'Lebih dari 500 ribu',
                                'kurang' => 'Kurang dari 500 ribu',
                            ]),
                    ])
                    ->query(function (Builder $query, array $data) {
                        if (!empty($data['donasi_filter'])) {
                            if ($data['donasi_filter'] === 'lebih') {
                                $query->where('jml_perolehan', '>=', 500000);
                            } elseif ($data['donasi_filter'] === 'kurang') {
                                $query->where('jml_perolehan', '<', 500000);
                            }
                        }
                        return $query;
                    }),

                Tables\Filters\Filter::make('Nama CS')
                    ->form([
                        Forms\Components\Select::make('nama_cs')
                            ->label('Nama CS')
                            ->options(
                                LaporanPerolehan::query()
                                    ->distinct()
                                    ->pluck('nama_cs', 'nama_cs')
                                    ->toArray()
                            )
                            ->searchable(),
                    ])
                    ->query(function (Builder $query, array $data) {
                        if (!empty($data['nama_cs'])) {
                            $query->where('nama_cs', $data['nama_cs']);
                        }
                        return $query;
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->headerActions([
                Action::make('export')
                    ->label('Export ke Excel')
                    ->form([
                        DatePicker::make('start_date')
                            ->label('Tanggal Mulai'),
                        DatePicker::make('end_date')
                            ->label('Tanggal Akhir'),
                        Select::make('nama_cs')
                            ->label('Nama CS')
                            ->options(LaporanPerolehan::pluck('nama_cs', 'nama_cs')->unique()->toArray())
                            ->placeholder('Pilih Nama CS')
                            ->searchable(),
                        Select::make('donasi_filter')
                            ->label('Jumlah Donasi')
                            ->options([
                                'lebih' => 'Lebih dari 500 ribu',
                                'kurang' => 'Kurang dari 500 ribu',
                            ])
                            ->placeholder('Pilih Filter Donasi'),
                        TextInput::make('no_hp')
                            ->label('Nomor HP')
                            ->placeholder('Masukkan Nomor HP'),
                    ])
                    ->action(function (array $data) {
                        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
                        $sheet = $spreadsheet->getActiveSheet();

                        $headers = [
                            'ID', 'Tanggal', 'Tim', 'DID', 'Nama CS', 'Perolehan Jam',
                            'Jumlah Database', 'Jumlah Perolehan', 'Nama Donatur', 'No HP',
                            'Rekening Zakat', 'Rekening Wakaf', 'Rekening Infaq',
                            'Program Cross Selling', 'Keterangan', 'Created At',
                        ];

                        foreach ($headers as $index => $header) {
                            $column = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($index + 1);
                            $sheet->setCellValue("{$column}1", $header);
                        }

                        $reports = LaporanPerolehan::query()
                            ->when($data['start_date'] ?? null, fn ($q) => $q->whereDate('tanggal', '>=', $data['start_date']))
                            ->when($data['end_date'] ?? null, fn ($q) => $q->whereDate('tanggal', '<=', $data['end_date']))
                            ->when($data['nama_cs'] ?? null, fn ($q) => $q->where('nama_cs', $data['nama_cs']))
                            ->when($data['donasi_filter'] ?? null, function ($q) use ($data) {
                                if ($data['donasi_filter'] === 'lebih') {
                                    $q->where('jml_perolehan', '>=', 500000);
                                } elseif ($data['donasi_filter'] === 'kurang') {
                                    $q->where('jml_perolehan', '<', 500000);
                                }
                            })
                            ->when($data['no_hp'] ?? null, fn ($q) => $q->where('no_hp', 'like', '%' . $data['no_hp'] . '%'))
                            ->get();

                        $row = 2;
                        foreach ($reports as $report) {
                            $sheet->setCellValue("A$row", $report->id);
                            $sheet->setCellValue("B$row", $report->tanggal);
                            $sheet->setCellValue("C$row", $report->tim);
                            $sheet->setCellValue("D$row", $report->did);
                            $sheet->setCellValue("E$row", $report->nama_cs);
                            $sheet->setCellValue("F$row", $report->perolehan_jam);
                            $sheet->setCellValue("G$row", $report->jml_database);
                            $sheet->setCellValue("H$row", $report->jml_perolehan);
                            $sheet->setCellValue("I$row", $report->nama_donatur);
                            $sheet->setCellValue("J$row", $report->no_hp);
                            $sheet->setCellValue("K$row", $report->zakat);
                            $sheet->setCellValue("L$row", $report->wakaf);
                            $sheet->setCellValue("M$row", $report->nama_produk);
                            $sheet->setCellValue("N$row", $report->prg_cross_selling);
                            $sheet->setCellValue("O$row", $report->keterangan);
                            $sheet->setCellValue("P$row", $report->created_at);
                            $row++;
                        }

                        $fileName = 'laporan_cs.xlsx';
                        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
                        $filePath = storage_path("app/public/$fileName");
                        $writer->save($filePath);

                        return response()->download($filePath)->deleteFileAfterSend();
                    }),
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
            'index'  => Pages\ListLaporanPerolehans::route('/'),
            'create' => Pages\CreateLaporanPerolehan::route('/create'),
            'edit'   => Pages\EditLaporanPerolehan::route('/{record}/edit'),
        ];
    }
}
