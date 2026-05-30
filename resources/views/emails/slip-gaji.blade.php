<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body style="margin: 0; padding: 0; background-color: #f1f5f9; font-family: 'Segoe UI', Arial, sans-serif;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #f1f5f9; padding: 40px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.06);">

                    {{-- Header --}}
                    <tr>
                        <td style="background: linear-gradient(135deg, #4338ca, #6366f1); padding: 32px 40px; text-align: center;">
                            <h1 style="color: #ffffff; font-size: 20px; margin: 0 0 4px 0; font-weight: 800; letter-spacing: -0.5px;">
                                UNIVERSITAS PAHLAWAN
                            </h1>
                            <p style="color: rgba(255,255,255,0.7); font-size: 11px; margin: 0; text-transform: uppercase; letter-spacing: 2px; font-weight: 700;">
                                Tuanku Tambusai · Bangkinang
                            </p>
                        </td>
                    </tr>

                    {{-- Body --}}
                    <tr>
                        <td style="padding: 40px;">
                            <p style="color: #1e293b; font-size: 15px; margin: 0 0 8px 0;">
                                Yth. <strong>{{ $detail->userDetail->nama_lengkap }}</strong>,
                            </p>
                            <p style="color: #64748b; font-size: 14px; line-height: 1.7; margin: 0 0 24px 0;">
                                Berikut terlampir slip gaji Anda untuk periode <strong style="color: #4338ca;">{{ $periodeName }}</strong>.
                                Silakan unduh file PDF yang terlampir pada email ini.
                            </p>

                            {{-- Summary Box --}}
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #f8fafc; border-radius: 12px; border: 1px solid #e2e8f0; margin-bottom: 24px;">
                                <tr>
                                    <td style="padding: 20px;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="padding: 6px 0;">
                                                    <span style="color: #94a3b8; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; font-weight: 800;">Gaji Pokok</span>
                                                </td>
                                                <td style="text-align: right; padding: 6px 0;">
                                                    <span style="color: #1e293b; font-size: 14px; font-weight: 700;">Rp {{ number_format($detail->gaji_pokok, 0, ',', '.') }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 6px 0;">
                                                    <span style="color: #059669; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; font-weight: 800;">Total Pendapatan</span>
                                                </td>
                                                <td style="text-align: right; padding: 6px 0;">
                                                    <span style="color: #059669; font-size: 14px; font-weight: 700;">Rp {{ number_format($detail->total_pendapatan, 0, ',', '.') }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 6px 0;">
                                                    <span style="color: #e11d48; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; font-weight: 800;">Total Potongan</span>
                                                </td>
                                                <td style="text-align: right; padding: 6px 0;">
                                                    <span style="color: #e11d48; font-size: 14px; font-weight: 700;">Rp {{ number_format($detail->total_potongan, 0, ',', '.') }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="2" style="padding: 8px 0 0 0;">
                                                    <hr style="border: none; border-top: 1px solid #e2e8f0; margin: 0;">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 8px 0 0 0;">
                                                    <span style="color: #1e293b; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; font-weight: 900;">Take Home Pay</span>
                                                </td>
                                                <td style="text-align: right; padding: 8px 0 0 0;">
                                                    <span style="color: #4338ca; font-size: 18px; font-weight: 900;">Rp {{ number_format($detail->gaji_bersih, 0, ',', '.') }}</span>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <p style="color: #94a3b8; font-size: 12px; line-height: 1.6; margin: 0;">
                                📎 File slip gaji dalam format PDF terlampir pada email ini.<br>
                                Jika ada pertanyaan, silakan hubungi bagian HRD.
                            </p>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td style="background-color: #f8fafc; padding: 20px 40px; border-top: 1px solid #e2e8f0; text-align: center;">
                            <p style="color: #94a3b8; font-size: 11px; margin: 0;">
                                Email ini dikirim secara otomatis oleh Sistem HR Universitas Pahlawan.<br>
                                &copy; {{ date('Y') }} Universitas Pahlawan Tuanku Tambusai
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
