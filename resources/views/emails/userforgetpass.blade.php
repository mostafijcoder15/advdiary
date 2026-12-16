<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<meta name="color-scheme" content="light">
<meta name="supported-color-schemes" content="light">
<title>Reset Your Password - Advocate's Diary</title>
<style>
@media only screen and (max-width: 620px) {
  .email-card { width: 100% !important; }
  .email-body { padding: 24px 20px !important; }
  .email-button { width: 100% !important; }
}
</style>
</head>
<body style="margin:0; padding:0; width:100% !important; background-color:#e8eef6; font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif; -webkit-text-size-adjust:none; color:#3d4852; line-height:1.5;">
<span style="display:none; max-height:0; overflow:hidden; opacity:0; color:transparent;">Reset your Advocate's Diary password. This link expires in 60 minutes.</span>

<table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="background-color:#e8eef6; margin:0; padding:32px 12px; width:100%;">
<tr>
<td align="center">
<table class="email-card" width="600" cellpadding="0" cellspacing="0" role="presentation" style="background-color:#ffffff; border-radius:10px; margin:0 auto; overflow:hidden; width:600px; box-shadow:0 4px 18px rgba(26,69,172,0.12);">

<!-- Brand header -->
<tr>
<td align="center" style="background-color:#1A45AC; padding:22px 32px;">
<div style="color:#ffffff; font-size:22px; font-weight:700; letter-spacing:0.3px;">Advocate's Diary</div>
<div style="color:#c9d8f8; font-size:12px; letter-spacing:1.5px; margin-top:4px; text-transform:uppercase;">Web Solution IT Ltd</div>
</td>
</tr>

<!-- Logo -->
<tr>
<td align="center" style="padding:28px 32px 0;">
<img src="{{ $message->embed(public_path('logo/lawsuit_email.png')) }}" alt="Advocate's Diary" width="96" height="96" style="border:0; display:block; height:96px; width:96px;">
</td>
</tr>

<!-- Body -->
<tr>
<td class="email-body" style="padding:24px 40px 32px;">
<h1 style="color:#1a2333; font-size:20px; font-weight:700; margin:0 0 12px;">Hello, {{ $user['name'] }}</h1>
<p style="color:#4a5568; font-size:15px; margin:0 0 14px;">You requested a password reset for your <strong>Advocate's Diary</strong> account. Click the button below to set a new password:</p>

<table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="margin:26px 0;">
<tr>
<td align="center">
<a href="{{ $user['url'] }}" class="email-button" style="background-color:#1A45AC; border-radius:6px; color:#ffffff; display:inline-block; font-size:16px; font-weight:600; padding:13px 42px; text-decoration:none;">Reset My Password</a>
</td>
</tr>
</table>

<table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="margin:0 0 16px;">
<tr>
<td style="background-color:#eaf1fd; border-left:4px solid #1A45AC; border-radius:4px; color:#1A45AC; font-size:14px; padding:12px 16px;">This password reset link will expire in <strong>60 minutes</strong>.</td>
</tr>
</table>

<p style="color:#718096; font-size:14px; margin:0 0 18px;">If you did not request a password reset, you can safely ignore this email. Your password will remain unchanged.</p>

<p style="color:#4a5568; font-size:15px; margin:0;">Regards,<br><strong>Web Solution IT Ltd</strong></p>

<table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="border-top:1px solid #e8e5ef; margin-top:24px; padding-top:20px;">
<tr>
<td>
<p style="color:#718096; font-size:13px; margin:0;">Button not working? Copy and paste this link into your browser:<br><a href="{{ $user['url'] }}" style="color:#1A45AC; word-break:break-all;">{{ $user['url'] }}</a></p>
</td>
</tr>
</table>
</td>
</tr>

</table>

<table width="600" cellpadding="0" cellspacing="0" role="presentation" style="margin:0 auto; width:600px;">
<tr>
<td align="center" style="padding:20px 12px 8px;">
<p style="color:#8a94a6; font-size:12px; margin:0;">This is an automated message from Advocate's Diary. Please do not reply to this email.</p>
<p style="color:#8a94a6; font-size:12px; margin:6px 0 0;">&copy; {{ date('Y') }} Advocate's Diary &middot; Web Solution IT Ltd. All rights reserved.</p>
</td>
</tr>
</table>

</td>
</tr>
</table>
</body>
</html>
