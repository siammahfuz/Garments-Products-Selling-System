<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class StoreNotification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $subjectLine,
        public string $viewName,
        public array $data = [],
    ) {}

    public function build(): self
    {
        return $this->subject($this->subjectLine)
            ->view($this->viewName, array_merge($this->data, [
                'storeName' => aa_setting('store_name', 'Aurelia Atelier'),
            ]));
    }
}
