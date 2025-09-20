<?php

namespace App\Mail;

use App\Models\Inquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class InquiryReplyMail extends Mailable
{
    use Queueable, SerializesModels;

    public $inquiry;
    public $subjectLine;
    public $messageBody;

    public function __construct(Inquiry $inquiry, $subjectLine, $messageBody)
    {
        $this->inquiry = $inquiry;
        $this->subjectLine = $subjectLine;
        $this->messageBody = $messageBody;
    }

    public function build()
    {
        return $this->subject($this->subjectLine)
                    ->view('emails.inquiry_reply')
                    ->with([
                        'messageBody' => $this->messageBody,
                        'inquiry' => $this->inquiry,
                    ]);
    }
}

