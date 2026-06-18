<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AutoReplyMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;
    /**
     * Create a new message instance.
     */
    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Auto Reply Mail',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'view.name',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }

    public function build()
    {
        if($this->data['form']=='Contact')
        {
            return $this->subject('We received your message')
            ->html("
            <div style='font-family: Arial, sans-serif; background:#f5f5f5; padding:20px;'>
                <table width='100%' cellpadding='0' cellspacing='0' style='max-width:600px; margin:auto; background:#ffffff; border-radius:6px; overflow:hidden;'>
    
                    <!-- Header -->
                    <tr>
                        <td style='background:#2c3e50; color:#ffffff; text-align:center; padding:15px;'>
                            <h2 style='margin:0;'>Pratap Enterprises</h2>
                        </td>
                    </tr>
    
                    <!-- Body -->
                    <tr>
                        <td style='padding:20px; color:#333333;'>
                            <h3 style='margin-top:0;'>Hello {$this->data['name']},</h3>
    
                            <p>Thank you for contacting us. We have received your message and our team will get back to you shortly.</p>
    
                            <table width='100%' cellpadding='10' cellspacing='0' style='background:#f9f9f9; border-left:4px solid #2c3e50; margin:20px 0;'>
                                <tr>
                                    <td>
                                        <strong>Your Message:</strong><br>
                                        {$this->data['message']}
                                    </td>
                                </tr>
                            </table>
    
                            <p>If your query is urgent, feel free to contact us.</p>
    
                            <br>
    
                            <p style='margin:0;'>Regards,</p>
                            <p style='margin:0; font-weight:bold;'>Pratap Enterprises Team</p>
                        </td>
                    </tr>
    
                    <!-- Footer -->
                    <tr>
                        <td style='background:#eeeeee; text-align:center; padding:10px; font-size:12px; color:#777;'>
                            © ".date('Y')." Pratap Enterprises. All rights reserved.
                        </td>
                    </tr>
    
                </table>
            </div>
            ");
        }
        if($this->data['form']=='Enquiry')
        {
            return $this->subject('We received your message')
            ->html("
            <div style='font-family: Arial, sans-serif; background:#f5f5f5; padding:20px;'>
                <table width='100%' cellpadding='0' cellspacing='0' style='max-width:600px; margin:auto; background:#ffffff; border-radius:6px; overflow:hidden;'>
    
                    <!-- Header -->
                    <tr>
                        <td style='background:#2c3e50; color:#ffffff; text-align:center; padding:15px;'>
                            <h2 style='margin:0;'>Pratap Enterprises</h2>
                        </td>
                    </tr>
    
                    <!-- Body -->
                    <tr>
                        <td style='padding:20px; color:#333333;'>
                            <h3 style='margin-top:0;'>Hello {$this->data['name']},</h3>
    
                            <p>Thank you for contacting us. We have received your message and our team will get back to you shortly.</p>
    
                            <table width='100%' cellpadding='10' cellspacing='0' style='background:#f9f9f9; border-left:4px solid #2c3e50; margin:20px 0;'>
                                <tr>
                                    <td>
                                        <strong>Your Message:</strong><br>
                                        {$this->data['message']}
                                    </td>
                                    
                                    <td>
                                        <strong>Your Product:</strong><br>
                                        {$this->data['prod_id']}
                                    </td>
                                </tr>
                            </table>
    
                            <p>If your query is urgent, feel free to contact us.</p>
    
                            <br>
    
                            <p style='margin:0;'>Regards,</p>
                            <p style='margin:0; font-weight:bold;'>Pratap Enterprises Team</p>
                        </td>
                    </tr>
    
                    <!-- Footer -->
                    <tr>
                        <td style='background:#eeeeee; text-align:center; padding:10px; font-size:12px; color:#777;'>
                            © ".date('Y')." Pratap Enterprises. All rights reserved.
                        </td>
                    </tr>
    
                </table>
            </div>
            ");
        }
    }
    
}
