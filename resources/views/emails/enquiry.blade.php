@php
    $row = fn ($label, $value) => $value ? '<tr><td style="padding:10px 0;border-top:1px solid #e3d9c6;font-size:11px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:#a8823d;width:130px;vertical-align:top;">'.e($label).'</td><td style="padding:10px 0;border-top:1px solid #e3d9c6;font-size:15px;color:#121418;">'.nl2br(e($value)).'</td></tr>' : '';
    $waReply = 'https://wa.me/'.$enquiry->whatsapp_phone.'?text='.rawurlencode('Hello '.$enquiry->name.', thank you for contacting ICONHOD about '.($enquiry->service?->title ?? 'your project').'.');
    $body = '<table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr><td class="px" style="padding:40px 48px 12px;">'
        .'<p style="margin:0 0 10px;font-size:11px;font-weight:700;letter-spacing:4px;text-transform:uppercase;color:#a8823d;">New enquiry · '.e($enquiry->reference).'</p>'
        .'<h1 class="h1" style="margin:0 0 6px;font-family:\'Bodoni Moda\',Didot,Georgia,serif;font-size:30px;line-height:1.15;color:#121418;">'.e($enquiry->name).'</h1>'
        .'<p style="margin:0 0 20px;color:#5b5348;">'.e($enquiry->service?->title ?? 'General enquiry').' · '.e($enquiry->location).'</p>'
        .'<table role="presentation" width="100%" cellpadding="0" cellspacing="0">'
        .$row('Phone', '+'.$enquiry->whatsapp_phone).$row('Email', $enquiry->email).$row('Budget', $enquiry->budget_label).$row('Timeline', $enquiry->timeline_label).$row('Details', $enquiry->message)
        .$row('Photos', $enquiry->getMedia('attachments')->count() ? $enquiry->getMedia('attachments')->count().' attached (see admin)' : null)
        .$row('Source', trim(($enquiry->utm_source ? $enquiry->utm_source.' / ' : '').($enquiry->page_url ?? '')))
        .'</table></td></tr><tr><td class="px" style="padding:20px 48px 44px;">'
        .'<table role="presentation" cellpadding="0" cellspacing="0"><tr>'
        .'<td style="background:#c8a15a;border-radius:4px;"><a href="'.e($waReply).'" style="display:inline-block;padding:14px 24px;font-size:12px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:#121418;text-decoration:none;">Reply on WhatsApp</a></td>'
        .'<td width="12">&nbsp;</td>'
        .'<td style="border:1px solid #c8a15a;border-radius:4px;"><a href="'.e($adminUrl).'" style="display:inline-block;padding:13px 24px;font-size:12px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:#121418;text-decoration:none;">Open in admin</a></td>'
        .'</tr></table></td></tr></table>';
@endphp
@include('emails.layout', ['body' => $body, 'subject' => 'New enquiry '.$enquiry->reference, 'theme' => 'signature', 'preheader' => $enquiry->name.' · '.($enquiry->service?->title ?? '').' · '.$enquiry->location])
