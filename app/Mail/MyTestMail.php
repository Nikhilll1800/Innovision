<?php
namespace App\Mail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MyTestMail extends Mailable
{
    use Queueable, SerializesModels;
  
    public $details;
   
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($details)
    {
        $this->details = $details;
    }
	
    public function build()
    {
        
        if ($this->details['subject'] == 'New Career Request From Innovision') {
            
            return $this->subject($this->details['subject'])
                ->view('careermail');
        }
        if ($this->details['subject'] == 'Innovision Careers') {
            
            return $this->subject($this->details['subject'])
                ->view('email.careermail_user');
        }
        if ($this->details['subject'] == 'Get In Touch(HomePage)') {
            
            return $this->subject($this->details['subject'])
                ->view('getintouch(home)');
        }
        if ($this->details['subject'] == 'New Contact Form Submission') {
            
            return $this->subject($this->details['subject'])
                ->view('contactusform');
        }
        if ($this->details['subject'] == 'Brochure Email') {
            
            return $this->subject($this->details['subject'])
                ->view('downloadbrochure');
        }
        if ($this->details['subject'] == 'Innovision Brochure') {
            
            return $this->subject($this->details['subject'])
                ->view('downloadbrochureuser');
        }
        if ($this->details['subject'] == 'Hire Us Training') {
            
            return $this->subject($this->details['subject'])
                ->view('hireusform');
        }
        if ($this->details['subject'] == 'Innovision Hiring') {
            
            return $this->subject($this->details['subject'])
                ->view('hireusformuser');
        }
        if ($this->details['subject'] == 'Innovision Get In Touch') {
            
            return $this->subject($this->details['subject'])
                ->view('email.getintouch_user');
        }
        if ($this->details['subject'] == 'Innovision Contact') {
            
            return $this->subject($this->details['subject'])
                ->view('email.contact_user');
        }
        if ($this->details['subject'] == 'Innovision Join Us(Manpower)') {
 
            return $this->subject($this->details['subject'])
                ->view('email.manpower_joinus');
        }
        if ($this->details['subject'] == 'Thank You for Reaching Out to Us!') {
 
            return $this->subject($this->details['subject'])
                ->view('email.manpower_joinus_user');
        }
        if ($this->details['subject'] == 'Innovision Get In Touch(Placement)') {
 
            return $this->subject($this->details['subject'])
                ->view('email.placement_get_in_touch');
        }
        if ($this->details['subject'] == 'Innovision Get In Touch(Skill Training)') {
 
            return $this->subject($this->details['subject'])
                ->view('email.placement_get_in_touch');
        }
        if ($this->details['subject'] == 'Innovision FAQs Form') {
 
            return $this->subject($this->details['subject'])
                ->view('email.faqs');
        }
        if ($this->details['subject'] == 'Innovision FAQs') {
 
            return $this->subject($this->details['subject'])
                ->view('email.faqs_user');
        }
        
        
	}
	
	
}
?>