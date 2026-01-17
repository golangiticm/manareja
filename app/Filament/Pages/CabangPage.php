<?php

namespace App\Filament\Pages;

use App\Models\CabangPage as ModelsCabangPage;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Pages\Page;

class CabangPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-sparkles';

    protected static string $view = 'filament.pages.cabang-page';

    
    protected static ?string $navigationGroup = 'Landing Page';


    public ?array $data = [];
    public ModelsCabangPage $record;
    public static function getNavigationLabel(): string
    {
        return __('Cabang Page');
    }

    public function mount(): void
    {
        $this->record = ModelsCabangPage::firstOrCreate([]);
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
            ->title('Cabang Page has been updated successfully.')
            ->success()
            ->send();
    }
}
