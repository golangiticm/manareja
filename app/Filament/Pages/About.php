<?php

namespace App\Filament\Pages;

use App\Models\About as ModelsAbout;
use Filament\Pages\Page;
use Filament\Forms\Form;
use Filament\Forms;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Wizard;
use Filament\Notifications\Notification;
use Filament\Support\Enums\Alignment;

class About extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-information-circle';

    protected static ?string $navigationLabel = 'About';

    protected static ?string $navigationGroup = 'Landing Page';

    protected static string $view = 'filament.pages.about';

    public ?array $data = [];

    public ModelsAbout $record;

    public function mount(): void
    {
        $this->record = ModelsAbout::firstOrCreate();
        $this->data = $this->record->toArray();
        $this->form->fill($this->data);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make(__('SEO Configurations'))
                    ->label(__('SEO Configurations'))
                    ->columns(1)
                    ->schema([
                        TextInput::make('meta_title')
                            ->label(__('Meta Title'))
                            ->columnSpanFull(),
                        Textarea::make('meta_description')
                            ->label(__('Meta Description'))
                            ->autosize()
                            ->rows(3)
                            ->columnSpanFull(),
                        TagsInput::make('meta_keywords')
                            ->separator(',')
                            ->placeholder('Tekan Enter untuk menambah tag')
                            ->label(__('Meta Keywords'))
                            ->columnSpanFull()
                            ->required(),
                    ])
                    ->columnSpanFull(),
                Wizard::make([
                    Wizard\Step::make('About')
                        ->schema([
                            Forms\Components\FileUpload::make('thumbnail')
                                ->label('thumbnail')
                                ->image()
                                ->directory('Athumbnail')
                                ->imageEditor()
                                ->imageEditorAspectRatios([
                                    '31:9',
                                    '21:9',
                                    '16:9',
                                    '4:3',
                                    '1:1',
                                ])
                                ->default(null),
                            Forms\Components\TextInput::make('link')->label('Link youtube tentang gereja'),
                            Forms\Components\RichEditor::make('description')
                                ->disableToolbarButtons([
                                    'attachFiles',
                                ])
                                ->columnSpanFull(),
                        ]),
                    Wizard\Step::make('Visi & Misi')
                        ->schema([
                            Forms\Components\RichEditor::make('visi')
                                ->disableToolbarButtons([
                                    'attachFiles',
                                ])
                                ->columnSpanFull(),
                            Forms\Components\RichEditor::make('misi')
                                ->disableToolbarButtons([
                                    'attachFiles',
                                ])
                                ->columnSpanFull(),
                        ]),
                    Wizard\Step::make('Sejarah Singkat')
                        ->schema([
                            Forms\Components\FileUpload::make('images')
                                ->label('Foto Kenangan Gereja')
                                ->image()
                                ->directory('images')
                                ->imageEditor()
                                ->multiple()
                                ->imageEditorAspectRatios([
                                    '31:9',
                                    '21:9',
                                    '16:9',
                                    '4:3',
                                    '1:1',
                                ])
                                ->default(null),
                            Forms\Components\RichEditor::make('sejarah')
                                ->disableToolbarButtons([
                                    'attachFiles',
                                ])
                                ->columnSpanFull(),
                        ]),
                    Wizard\Step::make('Struktur Organisasi')
                        ->schema([
                            Forms\Components\FileUpload::make('file')
                                ->label('File PDF Struktur Organisasi')
                                ->acceptedFileTypes(['application/pdf'])
                                ->maxSize(4096) // dalam KB = 2MB
                                ->directory('documents/so') // path penyimpanan relatif ke disk
                                ->preserveFilenames(),
                            Forms\Components\FileUpload::make('avatar_kepala_gembala')
                                ->label('Foto Kepala Gembala')
                                ->image()
                                ->directory('SO')
                                ->imageEditor()
                                ->imageEditorAspectRatios([
                                    '31:9',
                                    '21:9',
                                    '16:9',
                                    '4:3',
                                    '1:1',
                                ])
                                ->default(null),
                            Forms\Components\TextInput::make('name_kepala_gembala')
                                ->label('Nama Kepala Gembala'),

                            Forms\Components\Repeater::make('kepala_divisi')
                                ->label('Struktur Organisasi')
                                ->schema([
                                    Forms\Components\TextInput::make('title')
                                        ->label('Nama Divisi'),
                                    Forms\Components\TextInput::make('name')
                                        ->label('Nama Kepala Divisi'),
                                    Forms\Components\FileUpload::make('avatar')
                                        ->label('Foto Kepala Divisi')
                                        ->image()
                                        ->directory('SO')
                                        ->imageEditor()
                                        ->imageEditorAspectRatios(['1:1', '4:3', '16:9'])
                                        ->columnSpanFull(),
                                    Forms\Components\Repeater::make('dept')
                                        ->label('Departemen')
                                        ->schema([
                                            Forms\Components\TextInput::make('title')->label('Nama Dept')->required(),
                                            Forms\Components\TextInput::make('name')->label('Ketua Dept')->required(),
                                        ])
                                        ->columnSpanFull()
                                        ->defaultItems(0)
                                        ->addActionAlignment(Alignment::End)
                                        ->minItems(0)
                                        ->collapsible()
                                ])
                                ->columns(2)
                                ->collapsible()
                        ]),
                ])
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $this->record->update($data);

        Notification::make()
            ->title('Berhasil disimpan!')
            ->success()
            ->send();
    }
}
