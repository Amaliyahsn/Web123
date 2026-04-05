<!DOCTYPE html>
<html>
<body style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #f4f7f6; margin: 0; padding: 40px 0; width: 100%; -webkit-text-size-adjust: none;">
    <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td align="center">
                {{-- Container Luar --}}
                <table width="570" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 16px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); overflow: hidden; border: 1px solid #e5e7eb;">
                    
                    {{-- Header --}}
                    <tr>
                        <td style="background-color: #064e3b; padding: 30px; text-align: center;">
                            <h1 style="color: #ffffff; margin: 0; font-size: 20px;">Arabic Amiyah</h1>
                        </td>
                    </tr>

                    {{-- Inject Konten di sini --}}
                    <tr>
                        <td style="padding: 48px 40px;">
                            {{ $slot }}
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td style="text-align: center; padding: 24px 40px; background-color: #f9fafb; border-top: 1px solid #e5e7eb;">
                            <p style="font-size: 12px; color: #6b7280; margin: 0;">© {{ date('Y') }} Arabic Amiyah. All rights reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>