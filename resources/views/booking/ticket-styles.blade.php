<style id="ticket-styles">
    .flight-ticket { box-sizing: border-box; display: flex; flex-wrap: wrap; overflow: hidden; border: 1px solid var(--ticket-border, #D9D3C5); border-radius: 12px; background: var(--ticket-surface, #fff); color: var(--ticket-text, #161616); font: 16px system-ui, sans-serif; print-color-adjust: exact; -webkit-print-color-adjust: exact; break-inside: avoid; }
    @media screen {
        [data-theme="dark"] .flight-ticket {
            --ticket-border: var(--ui-border);
            --ticket-surface: var(--ui-surface);
            --ticket-raised: var(--ui-raised);
            --ticket-text: var(--ui-text);
            --ticket-muted: var(--ui-muted);
        }
    }
    .flight-ticket *, .flight-ticket *::before { box-sizing: border-box; }
    .flight-ticket > div { flex: 3 1 345px; min-width: 0; }
    .flight-ticket .stub { flex: 1 1 205px; min-width: 0; border-inline-start: 2px dashed var(--ticket-border, #D9D3C5); background: var(--ticket-raised, #F1ECE0); }
    .flight-ticket header { min-height: 80px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 6px 16px; padding: 14px 20px; background: #161616; color: #F8F5ED; border-bottom: 3px solid #F4BF68; }
    .flight-ticket section { padding: 16px 20px; }
    .flight-ticket h1, .flight-ticket h2 { margin: 0; color: inherit; font: 700 1.15rem/1.25 system-ui, sans-serif; overflow-wrap: anywhere; }
    .flight-ticket p { margin: 5px 0; color: inherit; }
    .flight-ticket .route { font-size: clamp(1.4rem, 4vw, 2.2rem); font-weight: 800; }
    .flight-ticket [dir="ltr"] { text-align: start; }
    .flight-ticket:dir(rtl) [dir="ltr"] { text-align: right; }
    .flight-ticket .label, .flight-ticket dt { color: var(--ticket-muted, #5E574E); font-size: .8rem; }
    .flight-ticket .cabin { font-size: .75rem; letter-spacing: .08em; text-transform: uppercase; }
    .flight-ticket .ticket-id { margin-top: 14px; padding-top: 10px; border-top: 1px solid var(--ticket-border, #D9D3C5); overflow-wrap: anywhere; }
    .flight-ticket dl { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 120px), 1fr)); gap: 10px; margin: 12px 0 0; }
    .flight-ticket .stub dl { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .flight-ticket dd { margin: 3px 0 0; font-weight: 700; overflow-wrap: anywhere; }
</style>
