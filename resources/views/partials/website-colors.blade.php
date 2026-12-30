
<style>
    :root {
        --site-background-color: {{ $settings?->background_color ?? '#F3F5F8' }};
        --site-header-color: {{ $settings?->header_color ?? '#07182E' }};
        --site-footer-color: {{ $settings?->footer_color ?? '#04101F' }};
        --site-primary-button-color: {{ $settings?->primary_button_color ?? '#C6A15B' }};
        --site-secondary-button-color: {{ $settings?->secondary_button_color ?? '#07182E' }};
        --site-text-color: {{ $settings?->text_color ?? '#10243C' }};
        --site-hover-color: {{ $settings?->button_hover_color ?? '#D8B875' }};

        --why-card-background: {{ $settings?->why_card_background_color ?? '#182B46' }};
        --why-card-title: {{ $settings?->why_card_title_color ?? '#FFFFFF' }};
        --why-card-description: {{ $settings?->why_card_description_color ?? '#C5CCD6' }};
        --why-card-icon: {{ $settings?->why_card_icon_color ?? '#D6B66A' }};
        --why-card-number: {{ $settings?->why_card_number_color ?? '#C6A15B' }};
        --why-card-border: {{ $settings?->why_card_border_color ?? '#C6A15B' }};
        --why-card-hover: {{ $settings?->why_card_hover_background_color ?? '#203653' }};
    }

    body {
        background: var(--site-background-color);
        color: var(--site-text-color);
    }

    .navbar {
        background: var(--site-header-color);
    }

    .footer {
        background: var(--site-footer-color);
    }

    .btn-primary,
    .nav-button,
    .contact-submit {
        background: var(--site-primary-button-color);
        color: var(--site-secondary-button-color);
    }

    .btn-primary:hover,
    .nav-button:hover,
    .contact-submit:hover {
        background: var(--site-hover-color);
    }

    .feature {
        background: var(--why-card-background);
        border: 1px solid var(--why-card-border);
    }

    .feature:hover {
        background: var(--why-card-hover);
        border-color: var(--why-card-border);
    }

    .feature h3 {
        color: var(--why-card-title);
    }

    .feature p {
        color: var(--why-card-description);
    }

    .feature-icon {
        color: var(--why-card-icon);
        border-color: var(--why-card-border);
    }

    .feature-number {
        color: var(--why-card-number);
    }
</style>
