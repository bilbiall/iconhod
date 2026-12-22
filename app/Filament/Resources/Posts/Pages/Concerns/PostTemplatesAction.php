<?php

namespace App\Filament\Resources\Posts\Pages\Concerns;

use App\Support\PostPreview;
use App\Support\PostTemplates;
use Filament\Actions\Action;
use Filament\Forms\Components\ViewField;
use Filament\Notifications\Notification;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Str;

/** Starter-template gallery and live preview for blog posts, shared by the create and edit pages */
trait PostTemplatesAction
{
    /** The blog page as it will look, from unsaved changes and fresh uploads */
    public function getLivePreviewHtml(): string
    {
        try {
            return PostPreview::render($this->form->getRawState(), $this->getRecord());
        } catch (\Throwable $e) {
            report($e);

            return '<p style="font-family:sans-serif;padding:24px;color:#b91c1c">Preview unavailable: '.e($e->getMessage()).'</p>';
        }
    }

    /** Large preview of the current (unsaved) post */
    protected function fullPreviewAction(): Action
    {
        return Action::make('fullPreview')
            ->label('Preview')
            ->icon(Heroicon::OutlinedEye)
            ->color('gray')
            ->modalHeading('Preview')
            ->modalWidth(Width::SevenExtraLarge)
            ->modalSubmitAction(false)
            ->modalCancelActionLabel('Close')
            ->modalContent(fn () => view('filament.blog.preview-frame', ['html' => $this->getLivePreviewHtml(), 'height' => '72vh', 'title' => 'Full preview']));
    }

    /** For the picker view: name, description, layout, cover photo and what the template contains */
    public function getPostTemplates(): array
    {
        $layouts = PostTemplates::layouts();
        $labels = ['text' => 'text', 'image' => 'photo', 'gallery' => 'gallery', 'before_after' => 'before & after', 'quote' => 'quote',
            'facts' => 'key facts', 'callout' => 'tip box', 'video' => 'video', 'projects' => 'project cards', 'cta' => 'WhatsApp box', 'divider' => 'divider'];

        return collect(PostTemplates::all())->map(function (array $t, string $key) use ($layouts, $labels) {
            $types = collect($t['content'])->pluck('type');
            $photos = collect($t['content'])->sum(fn ($b) => match ($b['type']) {
                'image' => 1, 'before_after' => 2, 'gallery' => count($b['data']['images'] ?? []), default => 0,
            });

            return [
                'key' => $key,
                'name' => $t['name'],
                'description' => $t['description'],
                'layout' => $t['layout'],
                'layout_label' => $layouts[$t['layout']]['label'],
                'cover' => $t['cover'] ? img($t['cover'], 800) : null,
                'summary' => trim($types->count().' blocks'.($photos ? ' · '.$photos.' '.\Illuminate\Support\Str::plural('photo', $photos) : '')),
                'features' => $types->unique()->reject(fn ($ty) => $ty === 'text')->map(fn ($ty) => $labels[$ty] ?? $ty)->values()->all(),
            ];
        })->values()->all();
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
            'cover_preset' => $t['cover'],
            'content' => $t['content'],
        ]));

        Notification::make()->title('"'.$t['name'].'" template loaded')
            ->body('Replace the text marked [EDIT] and swap the photos for your own: remove a photo with its × and drop in a new one, or use the pencil to crop it. Add, move or delete blocks as you like. The preview updates as you go.')
            ->success()->seconds(8)->send();
    }

    protected function templatesAction(bool $replacing = false): Action
    {
        return Action::make('templates')
            ->label('Templates')
            ->icon(Heroicon::OutlinedSquares2x2)
            ->color('gray')
            ->modalHeading('Choose a template')
            ->modalDescription($replacing
                ? 'This replaces the article blocks with the template. The title and excerpt stay.'
                : 'Each one comes with photos and a ready layout. Change any text, photo or block afterwards.')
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
