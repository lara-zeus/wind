<?php

namespace LaraZeus\Wind\Filament\Resources\LetterResource\Pages;

use Filament\Resources\Pages\EditRecord;
use LaraZeus\Wind\Events\ReplySent;
use LaraZeus\Wind\Filament\Resources\LetterResource;
use LaraZeus\Wind\Models\Letter;
use LaraZeus\Wind\WindPlugin;

class EditLetter extends EditRecord
{
    protected static string $resource = LetterResource::class;

    public function mount(int | string $record): void
    {
        parent::mount($record);

        $letter = $this->getRecord();

        if ($letter instanceof Letter && $letter->reply_message === null && strtoupper($letter->status) === WindPlugin::get()->getDefaultStatus()) {
            $letter->update(['status' => 'READ']);
        }
    }

    protected function afterSave(): void
    {
        $letter = $this->getRecord();

        if ($letter instanceof Letter && $letter->reply_message !== null) {
            $letter->update(['status' => 'REPLIED']);
            ReplySent::dispatch($letter);
        }
    }
}
