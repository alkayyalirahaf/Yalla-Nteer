@props(['label'])

<button type="button" class="search-calendar" aria-label="{{ $label }}" data-search-calendar hidden {{ $attributes }}>
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
        <rect x="3" y="5" width="18" height="16" rx="2"/>
        <path d="M7 3v4m10-4v4M3 10h18"/>
    </svg>
</button>
