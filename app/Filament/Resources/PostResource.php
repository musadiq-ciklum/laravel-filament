<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostResource\Pages;
use App\Models\Post;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationGroup = 'Content Management';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'Title';

    private const SLUG_FROM_TITLE_JS = <<<'JS'
        $wire.set('data.Slug', $el.value.normalize('NFKD').replace(/[\u0300-\u036f]/g, '').toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, ''), false)
        JS;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()->schema([
                    Forms\Components\Grid::make(2)->schema([
                        TextInput::make('Title')
                            ->maxLength(255)
                            ->required()
                            // Existing links must not break, so the slug only follows the title on create.
                            // Done in the browser: a live() response would discard text typed into the rich editor meanwhile.
                            ->extraInputAttributes(fn (string $operation): array => $operation === 'create'
                                ? ['x-on:blur' => self::SLUG_FROM_TITLE_JS]
                                : []),
                        TextInput::make('Slug')
                            ->alphaDash()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255)
                            ->required(),
                        Select::make('CategoryId')
                            ->label('Category')
                            ->relationship('category', 'Name')
                            ->preload()
                            ->searchable()
                            ->required(),
                        Select::make('Status')
                            ->options(config('constants.PostStatus'))
                            ->default('draft')
                            ->selectablePlaceholder(false)
                            ->required(),
                        FileUpload::make('FeaturedImage')
                            ->label('Image')
                            ->image()
                            // No SVG: it can carry scripts
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif'])
                            ->maxSize(5120)
                            ->disk('public')
                            ->directory('posts')
                            ->helperText('JPG, PNG, WebP or GIF, up to 5 MB.')
                            ->columnSpanFull(),
                        RichEditor::make('Content')
                            ->disableToolbarButtons(['attachFiles'])
                            ->required()
                            ->columnSpanFull(),
                    ]),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('PostId')->label('Id')->sortable(),
                ImageColumn::make('FeaturedImage')->label('Image')->disk('public'),
                TextColumn::make('Title')->sortable()->searchable()->limit(60),
                TextColumn::make('category.Name')->label('Category')->sortable()->searchable(),
                TextColumn::make('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => config("constants.PostStatus.$state", $state))
                    ->color(fn (string $state): string => $state === 'published' ? 'success' : 'gray')
                    ->sortable(),
                TextColumn::make('createdByUser.Username')->label('Author')->sortable()->searchable(),
                TextColumn::make('PublishedAt')->label('Published')->dateTime('d-M-Y')->sortable(),
            ])
            ->defaultSort('PostId', 'desc')
            ->filters([
                SelectFilter::make('CategoryId')
                    ->label('Category')
                    ->relationship('category', 'Name')
                    ->preload()
                    ->searchable(),
                SelectFilter::make('Status')
                    ->options(config('constants.PostStatus')),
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
            'index' => Pages\ListPosts::route('/'),
            'create' => Pages\CreatePost::route('/create'),
            'edit' => Pages\EditPost::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
}
