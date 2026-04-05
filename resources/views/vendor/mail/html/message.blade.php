<table width="100%" cellpadding="0" cellspacing="0">
    <tr>
        <td style="padding: 24px;">
            <div style="font-size: 16px; color: #374151; line-height: 1.7; margin-bottom: 24px;">
                {!! Illuminate\Mail\Markdown::parse($slot) !!}
            </div>
        </td>
    </tr>

    <tr>
        <td style="text-align: center; padding: 24px; background-color: #f3f4f6; border-top: 1px solid #e5e7eb; width: 100%;">
            <p style="text-align: center; font-size: 12px; color: #6b7280; margin: 0 0 8px 0; line-height: 1.4;">
                Email ini dikirim secara otomatis dan harap tidak membalas email ini.
            </p>
            <p style="text-align: center; font-size: 12px; color: #6b7280; margin: 0; line-height: 1.4;">
                &copy; {{ date('Y') }} Arabic Amiyah. All Rights Reserved.
            </p>
        </td>
    </tr>
</table>