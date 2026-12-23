<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CategoryResource\Pages;
use App\Models\Category;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static ?string $navigationIcon = 'heroicon-o-tag';

    protected static ?string $navigationGroup = 'Content Management';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'Name';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()->schema([
                    Forms\Components\Grid::make(2)->schema([
                        TextInput::make('Name')
                            ->unique(ignoreRecord: true)
                            ->maxLength(128)
                            ->required()
                            ->live(onBlur: true)
                            // Existing links must not break, so the slug only follows the name on create
                            ->afterStateUpdated(function (string $operation, ?string $state, Set $set) {
                                if ($operation === 'create') {
                                    $set('Slug', Str::slug($state));
                                }
                            }),
                        TextInput::make('Slug')
                            ->alphaDash()
                            ->unique(ignoreRecord: true)
                            ->maxLength(160)
                            ->required(),
                        TextInput::make('Description')
                            ->maxLength(255)
                            ->columnSpanFull(),
                    ]),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('CategoryId')->label('Id')->sortable(),
                TextColumn::make('Name')->sortable()->searchable(),
                TextColumn::make('Slug')->sortable()->searchable(),
                TextColumn::make('posts_count')->label('Posts')->counts('posts')->sortable(),
                TextColumn::make('CreatedAt')->label('Created')->dateTime('d-M-Y')->sortable(),
            ])
            ->defaultSort('Name')
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                DeleteAction::make()
                    ->before(function (Category $record, DeleteAction $action) {
                        if ($record->posts()->exists()) {
                            Notification::make()
                                ->title('Deletion failed')
                                ->body('Please delete or move the post(s) in this category first.')
                                ->danger()
                                ->send();

                            $action->cancel();
                        }
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCategories::route('/'),
            'create' => Pages\CreateCategory::route('/create'),
            'edit' => Pages\EditCategory::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
}
