<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BeritaResource\Pages;
use App\Filament\Resources\BeritaResource\RelationManagers;
use App\Models\Berita;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
// Added correct import for the new Schema based API
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class BeritaResource extends Resource
{
    protected static ?string $model = Berita::class;

    // FIX: Updated type hint for Filament v3.x/4.x compatibility
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-newspaper';
    
    // Customizing the labels to match the Malay language requirement
    protected static ?string $navigationLabel = 'Berita';
    protected static ?string $modelLabel = 'Berita Terkini';
    protected static ?string $pluralModelLabel = 'Berita Terkini';
    
    // FIX: Updated type hint for Filament v3.x/4.x compatibility
    protected static string | \UnitEnum | null $navigationGroup = 'Pengurusan Kandungan';

    // FIX: Changed form signature to use Schema for v3.x/4.x compatibility
    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Forms\Components\Section::make('Maklumat Berita')
                    ->description('Sila masukkan butiran berita di sini.')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Tajuk Berita')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Forms\Components\DatePicker::make('published_at')
                            ->label('Tarikh Diterbitkan')
                            ->required()
                            ->default(now()),

                        Forms\Components\FileUpload::make('thumbnail')
                            ->label('Gambar Utama (Thumbnail)')
                            ->image()
                            ->directory('berita-thumbnails')
                            ->imageEditor()
                            ->columnSpanFull(),

                        Forms\Components\RichEditor::make('description')
                            ->label('Kandungan Berita')
                            ->required()
                            ->columnSpanFull()
                            ->toolbarButtons([
                                'blockquote',
                                'bold',
                                'bulletList',
                                'h2',
                                'h3',
                                'italic',
                                'link',
                                'orderedList',
                                'redo',
                                'strike',
                                'underline',
                                'undo',
                            ]),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('thumbnail')
                    ->label('Gambar')
                    ->circular(),
                    
                Tables\Columns\TextColumn::make('title')
                    ->label('Tajuk')
                    ->searchable()
                    ->limit(50)
                    ->wrap(),

                Tables\Columns\TextColumn::make('published_at')
                    ->label('Tarikh')
                    ->date('d M Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dicipta Pada')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                    
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Dikemaskini Pada')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                //Tables\Actions\ViewAction::make(),
                //Tables\Actions\EditAction::make(),
                //Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                /*Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),*/
            ])
            ->emptyStateHeading('Tiada Berita')
            ->emptyStateDescription('Mula cipta berita baharu untuk dipaparkan di laman web.');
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
            'index' => Pages\ListBeritas::route('/'),
            'create' => Pages\CreateBerita::route('/create'),
            'edit' => Pages\EditBerita::route('/{record}/edit'),
        ];
    }
}