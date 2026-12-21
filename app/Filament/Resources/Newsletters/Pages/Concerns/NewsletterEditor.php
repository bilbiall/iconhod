<?php

namespace App\Filament\Resources\Newsletters\Pages\Concerns;

use App\Support\NewsletterPresets;
use App\Support\NewsletterRenderer;
use Filament\Actions\Action;
use Filament\Forms\Components\ViewField;
use Filament\Notifications\Notification;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;

/** Template picker + live preview, shared by the create and edit pages */
trait NewsletterEditor
{
    /** Rendered email for the live preview panel (uses unsaved changes and fresh uploads) */
    public function getLivePreviewHtml(): string
    {
        try {
            return app(NewsletterRenderer::class)->renderState($this->form->getRawState());
        } catch (\Throwable $e) {
            report($e);

            return '<p style="font-family:sans-serif;padding:24px;color:#b91c1c">Preview unavailable: '.e($e->getMessage()).'</p>';
        }
    }

    /** Thumbnail HTML for each preset, for the picker */
    public function getPresetPreviews(): array
    {
        $renderer = app(NewsletterRenderer::class);

        return collect(NewsletterPresets::all())->map(fn (array $p, string $key) => [
            'key' => $key,
            'name' => $p['name'],
            'description' => $p['description'],
            'html' => $renderer->renderState($p),
        ])->values()->all();
    }

    public function applyPreset(string $key): void
    {
        $preset = NewsletterPresets::get($key);
        if (! $preset) {
            return;
        }
        $current = $this->form->getRawState();
        $this->form->fill([
            'subject' => $preset['subject'] ?: ($current['subject'] ?? ''),
            'preheader' => $preset['preheader'] ?: ($current['preheader'] ?? ''),
            'template' => $preset['template'],
            'content' => $preset['content'],
        ]);
        Notification::make()->title('"'.$preset['name'].'" template loaded')
            ->body('Replace the text marked [EDIT] and swap in your own photos. The preview updates as you go.')
            ->success()->send();
    }

    protected function templatesAction(): Action
    {
        return Action::make('templates')
            ->label('Templates')
            ->icon(Heroicon::OutlinedSquares2x2)
            ->color('gray')
            ->modalHeading('Choose a template')
            ->modalDescription('Each one comes with photos and a ready layout. You can change everything afterwards.')
            ->modalWidth(Width::SevenExtraLarge)
            ->modalSubmitActionLabel('Use this template')
            ->schema([
                ViewField::make('preset')->hiddenLabel()->required()->default('monthly-journal')
                    ->view('filament.newsletter.template-picker')
                    ->validationMessages(['required' => 'Pick a template first.']),
            ])
            ->action(fn (array $data) => $this->applyPreset($data['preset']));
    }

    /** Full-size preview of the current (unsaved) email in a modal */
    protected function fullPreviewAction(): Action
    {
        return Action::make('fullPreview')
            ->label('Preview')
            ->icon(Heroicon::OutlinedEye)
            ->color('gray')
            ->modalHeading(fn () => ($this->form->getRawState()['subject'] ?? '') ?: 'Preview')
            ->modalDescription(fn () => $this->form->getRawState()['preheader'] ?? null)
            ->modalWidth(Width::FiveExtraLarge)
            ->modalSubmitAction(false)
            ->modalCancelActionLabel('Close')
            ->modalContent(fn () => view('filament.newsletter.full-preview', ['html' => $this->getLivePreviewHtml()]));
    }
}
