{{-- Explain's own buttons. Simplify's tokens first, Pelican's (Filament) colours without Simplify; never fixed colours. --}}
<style>
    .sx-problem-btn {
        display: inline-grid;
        place-items: center;
        width: 1.5rem;
        height: 1.5rem;
        margin-inline-start: 0.375rem;
        vertical-align: middle;
        border: 1px solid var(--ps-line, color-mix(in srgb, var(--gray-400, currentColor) 35%, transparent));
        border-radius: 0.375rem;
        background: transparent;
        color: inherit;
        cursor: pointer;
    }
    .sx-problem-btn:hover,
    .sx-problem-btn:focus-visible {
        border-color: var(--ps-accent, var(--primary-600, currentColor));
        outline: none;
    }
    .sx-problem-btn svg {
        width: 1rem;
        height: 1rem;
    }
    .sx-error-link {
        display: flex;
        gap: 0.625rem;
        align-items: flex-start;
        max-width: 28rem;
        margin: 1rem auto;
        padding: 0.75rem 1rem;
        border: 1px dashed var(--primary-500, currentColor);
        border-radius: 0.75rem;
        color: inherit;
        text-decoration: none;
    }
    .sx-error-link:hover,
    .sx-error-link:focus-visible {
        border-style: solid;
    }
    .sx-error-link svg {
        flex: none;
        width: 1.25rem;
        height: 1.25rem;
        margin-top: 0.125rem;
        color: var(--primary-500, currentColor);
    }
    .sx-error-link span span {
        opacity: 0.75;
    }
    /* Explain's window: as high as the screen at most. The header and the question field stay, the text between scrolls.
       It lies over Simplify's bottom bar on a phone, which would cover the field. */
    .fi-modal:has(.sx-window) > :is(.fi-modal-close-overlay, .fi-modal-window-ctn) {
        z-index: var(--ps-z-modal, 60);
    }
    .fi-modal-window-ctn:has(.sx-window) {
        padding: 1rem;
        overflow: hidden !important; /* over Filament's own overflow-y: auto, a longer selector */
    }
    .fi-modal-window:has(.sx-window) {
        max-height: calc(100dvh - 2rem);
        overflow: hidden;
    }
    .fi-modal-window .fi-modal-content:has(.sx-window) {
        display: flex;
        flex-direction: column;
        min-height: 0;
        padding-bottom: 1.25rem;
    }
    .sx-window,
    .sx-scroll,
    .sx-talk,
    .sx-turn {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }
    .sx-window,
    .sx-scroll {
        min-height: 0;
    }
    .sx-scroll {
        margin-inline: -1.5rem;
        padding: 0.125rem 1.5rem 0.5rem;
        overflow-y: auto;
        overscroll-behavior: contain;
    }
    .sx-scroll > * {
        flex: none;
    }
    .sx-question {
        align-self: flex-end;
        max-width: 85%;
        padding: 0.5rem 0.75rem;
        border-radius: 0.75rem;
        border-end-end-radius: 0.25rem;
        background: color-mix(in srgb, currentColor 9%, transparent);
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }
    .sx-answer {
        overflow-wrap: anywhere;
    }
    .sx-answer ol {
        margin-top: 0.5rem;
        padding-inline-start: 1.25rem;
        list-style: decimal;
    }
    .sx-wait {
        display: flex;
        gap: 0.5rem;
        align-items: center;
    }
    .sx-form {
        margin-inline: -1.5rem;
        padding: 0.75rem 1.5rem 0;
        border-top: 1px solid var(--ps-line, color-mix(in srgb, var(--gray-400, currentColor) 35%, transparent));
    }
    .sx-form form {
        display: flex;
        gap: 0.5rem;
        align-items: flex-end;
        margin-bottom: 0.375rem;
    }
    .sx-form textarea {
        flex: 1;
        min-width: 0;
        min-height: 2.25rem;
        max-height: 8rem;
        padding: 0.4375rem 0.75rem;
        border: 1px solid var(--ps-line-strong, color-mix(in srgb, var(--gray-400, currentColor) 50%, transparent));
        border-radius: 0.5rem;
        background: transparent;
        color: inherit;
        font-size: 0.875rem;
        line-height: 1.25rem;
        resize: none;
    }
    .sx-form textarea:focus {
        border-color: var(--ps-accent, var(--primary-600, currentColor));
        outline: 1px solid var(--ps-accent, var(--primary-600, currentColor));
        box-shadow: none;
    }
    .sx-form textarea:disabled {
        height: 0 !important; /* the question already shows above; over the height the field sets itself */
        color: transparent;
        opacity: 0.6;
    }
    .sx-form small {
        display: block;
        font-size: 0.75rem;
        opacity: 0.7;
    }
    .sx-form .sx-error {
        color: var(--danger-600, #dc2626);
        opacity: 1;
    }
    .dark .sx-form .sx-error {
        color: var(--danger-400, #f87171);
    }
    @media (max-width: 640px) {
        /* 16px: a phone zooms in on a smaller field. */
        .sx-form textarea {
            min-height: 2.75rem;
            padding-block: 0.6875rem;
            font-size: 1rem;
        }
        .sx-form .fi-btn {
            min-height: 2.75rem;
        }
    }
</style>
