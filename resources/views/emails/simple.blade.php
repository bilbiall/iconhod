@php
    $body = '<table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr><td class="px prose" style="padding:44px 48px;">'
        .'<h1 class="h1" style="margin:0 0 20px;font-family:\'Bodoni Moda\',Didot,Georgia,serif;font-size:30px;line-height:1.15;color:#121418;">'.e($heading).'</h1>'
        .'<div style="font-size:16px;line-height:1.7;color:#4f483f;">'.$html.'</div></td></tr></table>';
@endphp
@include('emails.layout', ['body' => $body, 'subject' => $subject, 'theme' => 'signature'])
