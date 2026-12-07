@props(['name'])

@php
    /*
     * Line icons for the landing page design (Home, Services), drawn to stand in for
     * the design's Material Symbols so no icon font has to load.
     */
    $paths = [
        'arrow_outward' => 'M6 18 18 6M8 6h10v10',
        'arrow_forward' => 'M4 12h16M14 6l6 6-6 6',
        'smart_toy' => 'M5 9h14v10H5zM12 4v5M9 13h1M14 13h1M9 16h6',
        'terminal' => 'M3 5h18v14H3zM7 10l2.5 2L7 14M12 14h5',
        'smartphone' => 'M7 2h10v20H7zM11 18h2',
        'architecture' => 'M12 2v4M12 6l-6 16M12 6l6 16M8 15h8',
        'account_tree' => 'M3 3h6v6H3zM15 15h6v6h-6zM15 3h6v6h-6zM6 9v9h9M9 6h6',
        'code' => 'M8 7 3 12l5 5M16 7l5 5-5 5',
        'devices' => 'M2 5h14v10H2zM6 19h6M18 9h4v11h-4z',
        'verified_user' => 'M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6zM8.5 12l2.5 2.5 4.5-5',
        'check_box' => 'M4 4h16v16H4zM8 12l3 3 5-6',
        'deployed_code' => 'M12 2 21 7v10l-9 5-9-5V7zM12 12l9-5M12 12 3 7M12 12v10',
        'reviews' => 'M3 4h18v13H10l-5 4v-4H3zM12 7l1.2 2.4 2.6.4-1.9 1.8.5 2.6L12 13l-2.4 1.2.5-2.6-1.9-1.8 2.6-.4z',
        'public' => 'M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18zM3 12h18M12 3c2.5 2.5 3.5 5.5 3.5 9s-1 6.5-3.5 9M12 3C9.5 5.5 8.5 8.5 8.5 12s1 6.5 3.5 9',
        'support_agent' => 'M4 13v-1a8 8 0 0 1 16 0v1M4 13h3v6H4zM17 13h3v6h-3zM20 19c0 2-2 3-5 3h-2',
        'search_insights' => 'M10 3a7 7 0 1 0 0 14 7 7 0 0 0 0-14zM15 15l6 6M7 12l2-2 2 2 2-3',
        'design_services' => 'M4 20l1-5L16 4l4 4L9 19l-5 1zM13 7l4 4',
        'code_blocks' => 'M4 4h16v16H4zM10 9l-3 3 3 3M14 9l3 3-3 3',
        'rocket_launch' => 'M14 4c3-1 5-1 6 0 1 1 1 3 0 6l-6 6-6-6zM8 10l-4 1 2 3M14 16l-1 4-3-2M6 18l-2 2',
        'sync' => 'M4 12a8 8 0 0 1 14-5.3L20 9M20 4v5h-5M20 12a8 8 0 0 1-14 5.3L4 15M4 20v-5h5',
        'layers' => 'M12 3 2 8l10 5 10-5zM2 13l10 5 10-5M2 17l10 5 10-5',
        'database' => 'M12 3c4.4 0 8 1.3 8 3s-3.6 3-8 3-8-1.3-8-3 3.6-3 8-3zM4 6v12c0 1.7 3.6 3 8 3s8-1.3 8-3V6M4 12c0 1.7 3.6 3 8 3s8-1.3 8-3',
        'cloud' => 'M7 18a4 4 0 0 1-.6-7.96A6 6 0 0 1 18 9.5a4.25 4.25 0 0 1-.5 8.5z',
        'dns' => 'M3 3h18v7H3zM3 14h18v7H3zM7 6.5h1M7 17.5h1',
        'bolt' => 'M13 2 4 14h7l-1 8 9-12h-7z',
        'mail' => 'M3 5h18v14H3zM3 6l9 7 9-7',
        'schedule' => 'M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18zM12 7v5l3 2',
        'gavel' => 'M14 3l7 7-3 3-7-7zM10 7 4 13l3 3 6-6M3 21h10',
        'event' => 'M3 5h18v16H3zM3 10h18M8 3v4M16 3v4',
        'campaign' => 'M3 10v4h4l6 5V5L7 10zM17 9a4 4 0 0 1 0 6',
        'fitness' => 'M2 12h20M5 8v8M19 8v8M8 6v12M16 6v12',
        'picture_as_pdf' => 'M6 2h9l5 5v15H6zM14 2v6h6M9 14h6M9 18h4',
        'child_care' => 'M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18zM9 10h.01M15 10h.01M9 15c1.5 1.5 4.5 1.5 6 0',
        'input' => 'M3 12h12M11 8l4 4-4 4M14 4h6v16h-6',
        'verified' => 'M12 2l2.6 2 3.2-.4.9 3.1 2.9 1.5-1.2 3 1.2 3-2.9 1.5-.9 3.1-3.2-.4L12 22l-2.6-2-3.2.4-.9-3.1-2.9-1.5 1.2-3-1.2-3 2.9-1.5.9-3.1 3.2.4zM8.5 12l2.5 2.5 4.5-5',
        'local_hospital' => 'M3 3h18v18H3zM12 7v10M7 12h10',
        'apartment' => 'M4 21V3h10v18M14 9h6v12M2 21h20M8 7h2M8 11h2M8 15h2M17 13h.01M17 17h.01',
        'hotel' => 'M3 19V6M3 14h18v5M21 14a3 3 0 0 0-3-3h-7v3M7 11.5h.01',
        'qa' => 'M3 3h18v18H3zM7 12l3.5 3.5L17 8.5',
        'consult' => 'M3 4h18v13H10l-5 4v-4H3z',
    ];
@endphp

<svg {{ $attributes->merge(['class' => 'size-5']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square" aria-hidden="true"><path d="{{ $paths[$name] }}"/></svg>
