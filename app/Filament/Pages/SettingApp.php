<?php

namespace App\Filament\Pages;

use App\Models\SettingApp as ModelsSettingApp;
use Filament\Forms\Form;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Wizard;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;


use Filament\Pages\Page;

class SettingApp extends Page implements HasForms
{
    use \Filament\Forms\Concerns\InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationLabel = 'Setting App';

    protected static ?string $navigationGroup = 'Landing Page';

    protected static string $view = 'filament.pages.setting-app';

    public ?array $data = [];

    public ModelsSettingApp $record;

    public function mount(): void
    {
        $this->record = ModelsSettingApp::firstOrCreate([]);
        $this->data = $this->record->toArray();
        $this->form->fill($this->data);
    }
    public function form(Form $form): Form
    {
        return $form
            ->statePath('data')
            ->components([
                Tabs::make()
                    ->tabs([
                        Tabs\Tab::make(__('Web Configuration'))
                            ->schema([
                                Section::make()
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('site_name')
                                            ->label(__('Site Name')),
                                        TextInput::make('site_title')
                                            ->label(__('Site Title')),
                                        TagsInput::make('site_keywords')
                                            ->separator(',') // Tambahkan separator jika perlu
                                            ->placeholder('Tekan Enter untuk menambah tag')
                                            ->label(__('Site Keywords'))
                                            ->columnSpanFull(),
                                        Textarea::make('site_description')
                                            ->autosize()
                                            ->columnSpanFull()
                                            ->rows(3)
                                            ->label(__('Site Description')),
                                        FileUpload::make('site_logo')
                                            ->directory('site-logos')
                                            ->disk('public')
                                            ->label(__('Site Logo'))
                                            ->image()
                                            ->imageEditor()
                                            ->imageEditorAspectRatios([
                                                '16:9',
                                                '4:3',
                                                '1:1',
                                            ])
                                            ->columnSpanFull(),
                                        FileUpload::make('site_favicon')
                                            ->directory('site-logos')
                                            ->disk('public')
                                            ->label(__('Site Favicon'))
                                            ->image()
                                            ->imageEditor()
                                            ->imageEditorAspectRatios([
                                                '16:9',
                                                '4:3',
                                                '1:1',
                                            ])
                                            ->columnSpanFull(),
                                    ]),
                            ]),
                        Tabs\Tab::make(__('Social Media'))
                            ->schema([
                                Section::make(__('Social Media'))
                                    ->columns(4)
                                    ->schema([
                                        // TextInput::make('contact_email')
                                        //     ->label(__('Contact Email'))
                                        //     ->prefixIcon('heroicon-o-envelope')
                                        //     ->email()
                                        //     ->required(),
                                        // TextInput::make('contact_phone')
                                        //     ->label(__('Contact Phone'))
                                        //     ->prefix('+62')
                                        //     ->mask('999-9999-99999')
                                        //     ->formatStateUsing(fn($state) => ltrim($state, '62'))
                                        //     ->dehydrateStateUsing(fn($state) => '62' . preg_replace('/\D/', '', $state))
                                        //     ->required(),
                                        TextInput::make('facebook_url')
                                            ->label(__('Facebook URL'))
                                            ->url(),
                                        TextInput::make('tiktok_url')
                                            ->label(__('TikTok URL'))
                                            ->url(),
                                        TextInput::make('instagram_url')
                                            ->label(__('Instagram URL'))
                                            ->url(),
                                        TextInput::make('youtube_url')
                                            ->label(__('Youtube URL'))
                                            ->url(),
                                    ]),
                            ]),
                        Tabs\Tab::make(__('Contact Information'))
                            ->schema([
                                Section::make(__('Phone'))
                                    ->schema([
                                        Forms\Components\Repeater::make('phones')
                                            ->label('Phone Kontak')
                                            ->schema([
                                                Forms\Components\TextInput::make('atas_nama')
                                                    ->prefixIcon('heroicon-o-user-circle'),
                                                Forms\Components\TextInput::make('number')
                                                    ->prefix('+62')
                                                    ->mask('999-9999-99999')
                                                    ->formatStateUsing(fn($state) => ltrim($state, '62'))
                                                    ->dehydrateStateUsing(fn($state) => '62' . preg_replace('/\D/', '', $state)),
                                            ])->columns(2),
                                    ]),
                                Section::make(__('Email'))
                                    ->schema([
                                        Forms\Components\Repeater::make('emails')
                                            ->label('Email Kontak')
                                            ->schema([
                                                Forms\Components\TextInput::make('atas_nama')
                                                    ->prefixIcon('heroicon-o-user-circle'),
                                                Forms\Components\TextInput::make('email')
                                                    ->prefixIcon('heroicon-o-envelope')
                                                    ->label('Email')
                                                    ->email(),
                                            ])->columns(2),
                                    ])
                            ]),
                        Tabs\Tab::make(__('Address Information'))
                            ->schema([
                                Section::make(__('Address Information'))
                                    ->columns(1)
                                    ->schema([
                                        TextInput::make('address')
                                            ->label(__('Address')),
                                        // TextInput::make('gmap_url')
                                        //     ->url()
                                        //     ->label(__('Google Maps URL')),
                                        TextArea::make('map_embed_code')
                                            ->rows(5)
                                            ->autosize()
                                            ->label(__('Map Embed Code')),
                                    ]),
                            ]),
                    ])
            ]);
    }
    // public function form(Form $form): Form
    // {
    //     return $form
    //         ->schema([
    //             Wizard::make([
    //                 Wizard\Step::make('Inisialisasi Web')
    //                     ->schema([
    //                         Forms\Components\TextInput::make('site_name')
    //                             ->label('Nama Website'),

    //                         Forms\Components\FileUpload::make('logo')
    //                             ->label('Logo Website')
    //                             ->image()
    //                             ->directory('logos')
    //                             ->imageEditor()
    //                             ->imageEditorAspectRatios([
    //                                 '16:9',
    //                                 '4:3',
    //                                 '1:1',
    //                             ])
    //                             ->default(null),

    //                         Forms\Components\Textarea::make('address')
    //                             ->label('Alamat Website'),
    //                     ]),
    //                 Wizard\Step::make('Telephone')
    //                     ->schema([
    //                         Forms\Components\Repeater::make('phones')
    //                             ->label('Nomor Telepon')
    //                             ->schema([
    //                                 Forms\Components\TextInput::make('atas_nama')
    //                                     ->prefixIcon('heroicon-o-user-circle')
    //                                     ->required(),
    //                                 Forms\Components\TextInput::make('number')
    //                                     ->prefixIcon('heroicon-o-phone')
    //                                     ->label('Nomor')
    //                                     ->mask('9999-9999-9999')
    //                                     ->tel()
    //                                     ->required(),
    //                             ])->columns(2),
    //                     ]),
    //                 Wizard\Step::make('Email')
    //                     ->schema([
    //                         Forms\Components\Repeater::make('emails')
    //                             ->label('Email Kontak')
    //                             ->schema([
    //                                 Forms\Components\TextInput::make('atas_nama')
    //                                     ->prefixIcon('heroicon-o-user-circle')
    //                                     ->required(),
    //                                 Forms\Components\TextInput::make('email')
    //                                     ->prefixIcon('heroicon-o-envelope')
    //                                     ->label('Email')
    //                                     ->email(),
    //                             ])->columns(2),

    //                     ]),
    //             ])
    //         ])
    //         ->statePath('data');
    // }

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
