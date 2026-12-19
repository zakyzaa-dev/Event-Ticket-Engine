<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Ticket Event Confirmation</title>
</head>

<body
    style="margin: 0; padding: 0; background-color: #f1f5f9; font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #1e293b;">
    <table width="100%" cellpadding="0" cellspacing="0" border="0"
        style="background-color: #f1f5f9; padding: 36px 16px;">
        <tr>
            <td align="center">
                <!-- Main Card -->
                <table width="100%" cellpadding="0" cellspacing="0" border="0"
                    style="max-width: 520px; background-color: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08); border: 1px solid #e2e8f0;">

                    <!-- Top Header Banner -->
                    <tr>
                        <td
                            style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); background-color: #4f46e5; padding: 32px 28px; text-align: center;">
                            <span
                                style="display: inline-block; background-color: rgba(255, 255, 255, 0.2); color: #ffffff; font-size: 11px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; padding: 5px 12px; border-radius: 999px; margin-bottom: 12px;">
                                &#10003; Registration Confirmed
                            </span>
                            <h1
                                style="margin: 0; color: #ffffff; font-size: 24px; font-weight: 700; letter-spacing: -0.3px;">
                                You're Going!
                            </h1>
                            <p style="margin: 6px 0 0; color: #e0e7ff; font-size: 14px;">
                                Here is your official event e-ticket
                            </p>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td style="padding: 28px 28px 16px;">
                            <p style="margin: 0 0 10px; font-size: 16px; color: #0f172a;">
                                Hello, <strong>{{ $username }}</strong> 👋
                            </p>
                            <p style="margin: 0 0 24px; font-size: 14px; line-height: 1.6; color: #475569;">
                                Thanks for signing up! Your spot has been secured. Save your ticket details below for
                                smooth entry at the venue.
                            </p>

                            <!-- E-Ticket Box -->
                            <table width="100%" cellpadding="0" cellspacing="0" border="0"
                                style="background-color: #f8fafc; border: 2px dashed #cbd5e1; border-radius: 12px; margin-bottom: 24px;">
                                <tr>
                                    <td style="padding: 20px; text-align: center;">
                                        <span
                                            style="display: block; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; color: #64748b; margin-bottom: 6px;">
                                            Ticket Code
                                        </span>
                                        <div
                                            style="display: inline-block; background-color: #eef2ff; color: #4338ca; font-family: 'Courier New', Courier, monospace; font-size: 24px; font-weight: 800; letter-spacing: 3px; padding: 10px 20px; border-radius: 8px; border: 1px solid #c7d2fe;">
                                            {{ $ticketCode }}
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 0 20px 20px;">
                                        <table width="100%" cellpadding="0" cellspacing="0" border="0"
                                            style="border-top: 1px solid #e2e8f0; padding-top: 14px; font-size: 13px;">
                                            <tr>
                                                <td style="padding: 6px 0; color: #64748b;">Event</td>
                                                <td
                                                    style="padding: 6px 0; text-align: right; font-weight: 600; color: #0f172a;">
                                                    {{ $eventName }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 6px 0; color: #64748b;">Attendee</td>
                                                <td
                                                    style="padding: 6px 0; text-align: right; font-weight: 600; color: #0f172a;">
                                                    {{ $username }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 6px 0; color: #64748b;">Register Time</td>
                                                <td
                                                    style="padding: 6px 0; text-align: right; font-weight: 600; color: #0f172a;">
                                                    {{ $registeredAt }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <!-- Info Note -->
                            <table width="100%" cellpadding="0" cellspacing="0" border="0"
                                style="background-color: #fffbeb; border-left: 4px solid #f59e0b; border-radius: 6px; margin-bottom: 12px;">
                                <tr>
                                    <td style="padding: 12px 14px; font-size: 13px; line-height: 1.5; color: #92400e;">
                                        <strong>Important:</strong> Please keep this ticket code for re-registration and
                                        event entry.
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td
                            style="background-color: #f8fafc; padding: 18px 28px; text-align: center; border-top: 1px solid #e2e8f0;">
                            <p style="margin: 0; font-size: 12px; color: #94a3b8;">
                                Sent automatically by <strong>{{ config('app.name') }}</strong>
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>

</html>
