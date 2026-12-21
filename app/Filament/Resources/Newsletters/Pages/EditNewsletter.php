<?php

namespace App\Filament\Resources\Newsletters\Pages;

use App\Filament\Resources\Newsletters\NewsletterActions;
use App\Filament\Resources\Newsletters\NewsletterResource;
use App\Filament\Resources\Newsletters\Pages\Concerns\NewsletterEditor;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditNewsletter extends EditRecord
{
    use NewsletterEditor;

    protected static string $resource = NewsletterResource::class;

    protected function getHeaderActions(): array
    {
        // Save first so test and send always use the latest content
        $saveFirst = fn (Action $action) => $action->before(fn () => $this->save(shouldRedirect: false, shouldSendSavedNotification: false));

        return [
            $this->fullPreviewAction(),
            $saveFirst(NewsletterActions::test()),
            $saveFirst(NewsletterActions::schedule()),
            NewsletterActions::unschedule(),
            $saveFirst(NewsletterActions::send())->after(fn () => $this->redirect(NewsletterResource::getUrl('view', ['record' => $this->record]))),
            ActionGroup::make([
                $this->templatesAction()->label('Replace with a template')
                    ->modalDescription('This replaces the current content blocks. Subject and preheader are only replaced if the template has its own.'),
                NewsletterActions::duplicate(),
                DeleteAction::make(),
            ]),
        ];
    }
}
