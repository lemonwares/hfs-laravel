<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>New Consultation Request</title>
  <style>
    body { margin: 0; padding: 0; background: #f7f9fd; font-family: 'Helvetica Neue', Arial, sans-serif; color: #090e29; }
    .wrapper { max-width: 600px; margin: 32px auto; background: #ffffff; border-radius: 16px; border: 1px solid #e2e8f0; overflow: hidden; }
    .header { background: #0D21A5; padding: 32px 40px; }
    .header-label { font-size: 10px; font-weight: 900; letter-spacing: 0.15em; text-transform: uppercase; color: #B9C7E8; margin-bottom: 6px; }
    .header-title { font-size: 22px; font-weight: 800; color: #ffffff; margin: 0; }
    .header-sub { font-size: 12px; color: #B9C7E8; margin-top: 4px; }
    .body { padding: 36px 40px; }
    .field-label { font-size: 9px; font-weight: 900; letter-spacing: 0.15em; text-transform: uppercase; color: #94a3b8; margin-bottom: 4px; }
    .field-value { font-size: 14px; font-weight: 700; color: #0f172a; margin-bottom: 24px; }
    .message-box { background: #f7f9fd; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; margin-bottom: 28px; }
    .message-text { font-size: 13px; line-height: 1.7; color: #475569; font-weight: 600; white-space: pre-wrap; }
    .reply-btn { display: inline-block; background: #0D21A5; color: #ffffff; font-size: 12px; font-weight: 800; padding: 14px 28px; border-radius: 100px; text-decoration: none; }
    .divider { border: none; border-top: 1px solid #e2e8f0; margin: 28px 0; }
    .footer { background: #f7f9fd; padding: 20px 40px; border-top: 1px solid #e2e8f0; }
    .footer-text { font-size: 10px; color: #94a3b8; font-weight: 600; }
    .gold { color: #D1D067; }
  </style>
</head>
<body>
  <div class="wrapper">
    <div class="header">
      <p class="header-label">HFS Consult — Advisory Request</p>
      <h1 class="header-title">New Consultation Request</h1>
      <p class="header-sub">Someone reached out via the website contact form.</p>
    </div>

    <div class="body">
      <p class="field-label">Full Name</p>
      <p class="field-value">{{ $senderName }}</p>

      <p class="field-label">Email Address</p>
      <p class="field-value">{{ $senderEmail }}</p>

      <p class="field-label">Message</p>
      <div class="message-box">
        <p class="message-text">{{ $senderMessage }}</p>
      </div>

      <a href="mailto:{{ $senderEmail }}?subject=Re: Your HFS Consult Inquiry" class="reply-btn">
        Reply to {{ $senderName }}
      </a>

      <hr class="divider">

      <p style="font-size:11px; color:#64748b; font-weight:600; margin:0;">
        This message was submitted through the <strong>hfsconsult.org</strong> contact form.
        Simply hit <em>Reply to {{ $senderName }}</em> above — the reply-to address is already set.
      </p>
    </div>

    <div class="footer">
      <p class="footer-text">
        &copy; {{ date('Y') }} <strong>HFS Consult Limited</strong> &mdash;
        <span class="gold">Investing with Clarity &amp; Confidence.</span>
      </p>
    </div>
  </div>
</body>
</html>
