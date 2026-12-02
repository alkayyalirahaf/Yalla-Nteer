<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->isLocale('ar') ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <script src="{{ asset('assets/theme.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('assets/theme-tokens.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/theme-switch.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/booking-backdrop.css') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ asset('assets/assistant-shortcut.css') }}">
    <title>{{ __("Ticket") }} {{ $ticket->ticket_number }} &middot; {{ __('Wijha') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/wijha-mark.svg') }}">
    @include('booking.ticket-styles')
    <style>
        body { margin: 0; padding: clamp(12px, 5vw, 56px); background: var(--ui-bg); color: var(--ui-text); font: 16px system-ui, sans-serif; }
        main { max-width: 940px; margin: auto; }
        nav { margin-bottom: 20px; display: flex; flex-wrap: wrap; gap: 10px; align-items: center; }
        nav a { margin-inline-end: auto; color: var(--ui-link); }
        .ticket-action { display: grid; place-items: center; width: 44px; height: 44px; padding: 0; border: 0; background: transparent; color: var(--ui-link); cursor: pointer; }
        .ticket-action:focus-visible { outline: 2px solid currentColor; outline-offset: 2px; border-radius: 6px; }
        .ticket-action:disabled { opacity: .65; cursor: wait; }
        .download-error { color: var(--ui-danger); margin-bottom: 16px; }
        @media print {
            body { background: white; padding: 0; }
            nav, .download-error, .assistant-shortcut { display: none; }
        }
    </style>
</head>
<body class="site-backdrop ticket-backdrop">
    @php($leg = $ticket->bookingFlight)
    <main>
        <nav aria-label="{{ __('Ticket actions') }}">
            <x-theme-switch />
            <a href="{{ route('my.booking', $leg->booking->code) }}">{{ __('Back to booking') }}</a>
            <button class="ticket-action" type="button" aria-label="{{ __('Print') }}" title="{{ __('Print') }}" onclick="window.print()">
                <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6 9V3h12v6M6 17H4a2 2 0 0 1-2-2v-4a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v4a2 2 0 0 1-2 2h-2M6 14h12v7H6zM6 12h1"/>
                </svg>
            </button>
            <button id="download-ticket" class="ticket-action" type="button" aria-label="{{ __('Download PDF') }}" title="{{ __('Download PDF') }}">
                <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 3v12m-5-5 5 5 5-5M4 16v3a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-3"/>
                </svg>
            </button>
        </nav>
        <p id="download-error" class="download-error" role="alert" hidden>{{ __('Could not download the PDF. Please try again.') }}</p>
        @include('booking.ticket-card', ['bookingCode' => $leg->booking->code, 'standalone' => true])
    </main>
    @unless(request()->is('admin', 'admin/*', 'airline', 'airline/*'))
        <x-assistant-shortcut />
    @endunless
    <script>
        function ticketPdf(canvas) {
            const jpeg = Uint8Array.from(atob(canvas.toDataURL('image/jpeg', .95).split(',')[1]), byte => byte.charCodeAt(0));
            const width = Math.min(720, canvas.width / 2);
            const height = Math.round(width * canvas.height / canvas.width);
            const commands = `q ${width} 0 0 ${height} 18 18 cm /Ticket Do Q`;
            const objects = [
                ['<< /Type /Catalog /Pages 2 0 R >>'],
                ['<< /Type /Pages /Kids [3 0 R] /Count 1 >>'],
                [`<< /Type /Page /Parent 2 0 R /MediaBox [0 0 ${width + 36} ${height + 36}] /Resources << /XObject << /Ticket 4 0 R >> >> /Contents 5 0 R >>`],
                [`<< /Type /XObject /Subtype /Image /Width ${canvas.width} /Height ${canvas.height} /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length ${jpeg.length} >>\nstream\n`, jpeg, '\nendstream'],
                [`<< /Length ${commands.length} >>\nstream\n${commands}\nendstream`],
            ];
            const parts = ['%PDF-1.4\n'];
            const offsets = [];
            let size = parts[0].length;
            for (const [index, object] of objects.entries()) {
                const pieces = [`${index + 1} 0 obj\n`, ...object, '\nendobj\n'];
                offsets.push(size);
                parts.push(...pieces);
                size += pieces.reduce((total, piece) => total + piece.length, 0);
            }
            const entries = offsets.map(offset => `${String(offset).padStart(10, '0')} 00000 n \n`).join('');
            parts.push(`xref\n0 6\n0000000000 65535 f \n${entries}trailer\n<< /Size 6 /Root 1 0 R >>\nstartxref\n${size}\n%%EOF\n`);
            return new Blob(parts, { type: 'application/pdf' });
        }

        const downloadButton = document.querySelector('#download-ticket');
        downloadButton.addEventListener('click', async () => {
            const ticket = document.querySelector('#ticket');
            const error = document.querySelector('#download-error');
            downloadButton.disabled = true;
            error.hidden = true;

            try {
                const width = ticket.offsetWidth;
                const height = ticket.offsetHeight;
                const markup = new XMLSerializer().serializeToString(ticket);
                const styles = document.querySelector('#ticket-styles').textContent;
                const svg = `<svg xmlns="http://www.w3.org/2000/svg" width="${width}" height="${height}">
                    <foreignObject width="100%" height="100%"><div xmlns="http://www.w3.org/1999/xhtml" dir="${document.documentElement.dir}" style="font:16px system-ui,sans-serif">
                    <style><![CDATA[${styles}]]></style>${markup}</div></foreignObject></svg>`;
                const image = new Image();
                image.src = 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(svg);
                await image.decode();

                const canvas = document.createElement('canvas');
                canvas.width = width * 2;
                canvas.height = height * 2;
                const context = canvas.getContext('2d');
                context.fillStyle = '#ffffff';
                context.fillRect(0, 0, canvas.width, canvas.height);
                context.drawImage(image, 0, 0, canvas.width, canvas.height);
                const url = URL.createObjectURL(ticketPdf(canvas));
                const link = document.createElement('a');
                link.href = url;
                link.download = `Yalla-Teer-${ticket.dataset.number}.pdf`;
                link.click();
                setTimeout(() => URL.revokeObjectURL(url), 1000);
            } catch {
                error.hidden = false;
            } finally {
                downloadButton.disabled = false;
            }
        });
    </script>
</body>
</html>
