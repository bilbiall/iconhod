<?php

namespace App\Filament\Resources\Posts\Pages\Concerns;

use App\Support\PostTemplates;
use Filament\Actions\Action;
use Filament\Forms\Components\ViewField;
use Filament\Notifications\Notification;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Str;

/** Starter-template gallery for blog posts, shared by the create and edit pages */
trait PostTemplatesAction
{
    /** For the picker view */
    public function getPostTemplates(): array
    {
        $layouts = PostTemplates::layouts();

        return collect(PostTemplates::all())->map(fn (array $t, string $key) => [
            'key' => $key,
            'name' => $t['name'],
            'description' => $t['description'],
            'layout' => $t['layout'],
            'layout_label' => $layouts[$t['layout']]['label'],
        ])->values()->all();
    }

    public function applyPostTemplate(string $key): void
    {
        $t = PostTemplates::get($key);
        if (! $t) {
            return;
        }
        $state = $this->form->getRawState();
        $title = ($state['title'] ?? '') ?: $t['title'];

        $this->form->fill(array_merge($state, [
            'layout' => $t['layout'],
            'title' => $title,
            'slug' => ($state['slug'] ?? '') ?: Str::slug(str_replace('[EDIT]', '', $title)),
            'excerpt' => ($state['excerpt'] ?? '') ?: $t['excerpt'],
            'body' => $t['body'],
        ]));

        Notification::make()->title('"'.$t['name'].'" template loaded')
            ->body($t['body'] === '' ? null : 'Replace the text marked [EDIT]. You can change the page layout at any time.')
            ->success()->send();
    }

    protected function templatesAction(bool $replacing = false): Action
    {
        return Action::make('templates')
            ->label('Templates')
            ->icon(Heroicon::OutlinedSquares2x2)
            ->color('gray')
            ->modalHeading('Choose a template')
            ->modalDescription($replacing
                ? 'This replaces the article text with the template. The title, excerpt and photos stay.'
                : 'Each one sets a page layout and gives you a structure to write into. You can change everything afterwards.')
            ->modalWidth(Width::SevenExtraLarge)
            ->modalSubmitActionLabel('Use this template')
            ->schema([
                ViewField::make('template')->hiddenLabel()->required()->default('project-story')
                    ->view('filament.blog.template-picker')
                    ->validationMessages(['required' => 'Pick a template first.']),
            ])
            ->action(fn (array $data) => $this->applyPostTemplate($data['template']));
    }
}
