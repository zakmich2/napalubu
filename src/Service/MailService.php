<?php

namespace App\Service;

use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mailer\Transport\Smtp\EsmtpTransport;
use Symfony\Component\Mime\Address;


/**
 * Description of MailService
 *
 * @author Dell
 */
class MailService {
    private MailerInterface $mailer;
    private Address $fromEmail;
    
    public function __construct(MailerInterface $mailer) {
        $transport = (new EsmtpTransport('smtp.websupport.cz'))
                ->setUsername('automat@napalubu.eu')
                ->setPassword('Nx0uH*Qe#B');
        $this->mailer = $mailer;
        $this->fromEmail = new Address('automat@napalubu.eu', 'Automat - Půjčovna lodí Napalubu, s. r. o.');;
    }
    
    public function getMailer():Mailer{
        return $this->mailer;
    }
    
    public function sendEmail($email){
        $email->addFrom($this->fromEmail);
        $this->mailer->send($email);
    }    
}
