<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function build()
    {
        if($this->data['form']=='Contact')
        {
            return $this->subject('New Contact Form Submission')
            ->replyTo($this->data['email'])
            ->html("
            <div style='font-family: Arial, sans-serif; background:#f5f5f5; padding:20px;'>
                <table width='100%' cellpadding='0' cellspacing='0' style='max-width:600px; margin:auto; background:#ffffff; border-radius:6px; overflow:hidden;'>
    
                    <!-- Header -->
                    <tr>
                        <td style='background:#34495e; color:#ffffff; text-align:center; padding:15px;'>
                            <h2 style='margin:0;'>New Contact Enquiry</h2>
                        </td>
                    </tr>
    
                    <!-- Body -->
                    <tr>
                        <td style='padding:20px; color:#333;'>
    
                            <p>You have received a new message from your website contact form.</p>
    
                            <table width='100%' cellpadding='10' cellspacing='0' style='border-collapse:collapse; margin-top:15px;'>
    
                                <tr>
                                    <td style='background:#f2f2f2; width:120px;'><strong>Name</strong></td>
                                    <td>{$this->data['name']}</td>
                                </tr>
                                <tr>
                                    <td style='background:#f2f2f2; width:120px;'><strong>Mobile</strong></td>
                                    <td>{$this->data['mobile']}</td>
                                </tr>
    
                                <tr>
                                    <td style='background:#f2f2f2;'><strong>Email</strong></td>
                                    <td>{$this->data['email']}</td>
                                </tr>
    
                                <tr>
                                    <td style='background:#f2f2f2; vertical-align:top;'><strong>Message</strong></td>
                                    <td>{$this->data['message']}</td>
                                </tr>
    
                            </table>
    
                            <br>
    
                            <p style='font-size:13px; color:#777;'>
                                You can reply directly to this email to respond to the user.
                            </p>
    
                        </td>
                    </tr>
    
                    <!-- Footer -->
                    <tr>
                        <td style='background:#eeeeee; text-align:center; padding:10px; font-size:12px; color:#777;'>
                            © ".date('Y')." Pratap Enterprises
                        </td>
                    </tr>
    
                </table>
            </div>
            ");
        }
         if($this->data['form']=='Enquiry')
         {
             return $this->subject('New Product Enquiry Form Submission')
            ->replyTo($this->data['email'])
            ->html("
            <div style='font-family: Arial, sans-serif; background:#f5f5f5; padding:20px;'>
                <table width='100%' cellpadding='0' cellspacing='0' style='max-width:600px; margin:auto; background:#ffffff; border-radius:6px; overflow:hidden;'>
    
                    <!-- Header -->
                    <tr>
                        <td style='background:#34495e; color:#ffffff; text-align:center; padding:15px;'>
                            <h2 style='margin:0;'>New Product Enquiry</h2>
                        </td>
                    </tr>
    
                    <!-- Body -->
                    <tr>
                        <td style='padding:20px; color:#333;'>
    
                            <p>You have received a new message from your website Product Enquiry.</p>
    
                            <table width='100%' cellpadding='10' cellspacing='0' style='border-collapse:collapse; margin-top:15px;'>
    
                                <tr>
                                    <td style='background:#f2f2f2; width:120px;'><strong>Name</strong></td>
                                    <td>{$this->data['name']}</td>
                                </tr>
                                <tr>
                                    <td style='background:#f2f2f2; width:120px;'><strong>Mobile</strong></td>
                                    <td>{$this->data['mobile']}</td>
                                </tr>
    
                                <tr>
                                    <td style='background:#f2f2f2;'><strong>Product</strong></td>
                                    <td>{$this->data['prod_id']}</td>
                                </tr>
                                
                                
                                <tr>
                                    <td style='background:#f2f2f2;'><strong>address</strong></td>
                                    <td>{$this->data['address']}</td>
                                </tr>
                                
                                <tr>
                                    <td style='background:#f2f2f2;'><strong>city</strong></td>
                                    <td>{$this->data['city']}</td>
                                </tr>
                                
                                <tr>
                                    <td style='background:#f2f2f2;'><strong>country</strong></td>
                                    <td>{$this->data['country']}</td>
                                </tr>
                                
                                <tr>
                                    <td style='background:#f2f2f2;'><strong>Email</strong></td>
                                    <td>{$this->data['email']}</td>
                                </tr>
    
                                <tr>
                                    <td style='background:#f2f2f2; vertical-align:top;'><strong>Message</strong></td>
                                    <td>{$this->data['message']}</td>
                                </tr>
    
                            </table>
    
                            <br>
    
                            <p style='font-size:13px; color:#777;'>
                                You can reply directly to this email to respond to the user.
                            </p>
    
                        </td>
                    </tr>
    
                    <!-- Footer -->
                    <tr>
                        <td style='background:#eeeeee; text-align:center; padding:10px; font-size:12px; color:#777;'>
                            © ".date('Y')." Pratap Enterprises
                        </td>
                    </tr>
    
                </table>
            </div>
            ");
         }
             
        
    }
}
