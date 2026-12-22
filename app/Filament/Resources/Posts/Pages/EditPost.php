<?php

namespace App\Filament\Resources\Posts\Pages;

use App\Filament\Resources\Posts\Pages\Concerns\PostTemplatesAction;
use App\Filament\Resources\Posts\PostResource;
use App\Models\Post;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditPost extends EditRecord
{
    use PostTemplatesAction;

    protected static string $resource = PostResource::class;

    /** Posts written before blocks existed open as one text block */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        if (empty($data['content']) && filled($data['body'] ?? null)) {
            $data['content'] = [['type' => 'text', 'data' => ['heading' => '', 'content' => $data['body']]]];
        }

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
            $this->templatesAction(replacing: true),
            $this->fullPreviewAction(),
            Action::make('view')->label('View on site')->icon(Heroicon::OutlinedArrowTopRightOnSquare)->color('gray')
                ->url(fn (Post $record) => route('blog.show', $record->slug))->openUrlInNewTab(),
            DeleteAction::make(),
        ];
    }
}
