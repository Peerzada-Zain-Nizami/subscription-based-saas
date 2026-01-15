<p>Dear {{ $full_name }},</p>

<p>Thank you for choosing ORMAF. Please find your invoice attached.</p>

<p>
    <strong>Summary</strong><br>
    Sub Total: ${{ number_format($sub_total, 2) }}<br>
    Discount: ${{ number_format($discount, 2) }}<br>
    Tax: ${{ number_format($tax, 2) }}<br>
    Amount Due: ${{ number_format($amount_due, 2) }}
</p>

<p>Best regards,<br>ORMAF Team</p>


