<?php

namespace App\Filament\Pages;

use App\Models\ContactPage as ModelsContactPage;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Pages\Page;

class ContactPage extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-phone';

    protected static string $view = 'filament.pages.contact-page';

     protected static ?string $navigationGroup = 'Landing Page';


    public ?array $data = [];
    public ModelsContactPage $record;
    public static function getNavigationLabel(): string
    {
        return __('Contact Page');
    }

    public function mount(): void
    {
        $this->record = ModelsContactPage::firstOrCreate([]);
        $this->data = $this->record->toArray();
        $this->form->fill($this->data);
    }

    public function form(Form $form): Form
    {
        return $form
            ->statePath('data')
            ->components([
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
            ]);
    }

    public function save()
    {
        $this->record->update($this->form->getState());
        \Filament\Notifications\Notification::make()
            ->title('Contact Page has been updated successfully.')
            ->success()
            ->send();
    }

}
