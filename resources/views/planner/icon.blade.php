{{-- Simple line illustrations for planner choices. $name; drawn in currentColor so they follow text colour. --}}
@php($s = 'fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"')
<svg viewBox="0 0 64 48" class="{{ $class ?? 'h-12 w-16' }}" aria-hidden="true" focusable="false">
@switch($name)
    @case('hood-box')
        <path {!! $s !!} d="M18 4h28v26H18zM12 30h40v4H12zM22 34v6h20v-6"/>@break
    @case('hood-tapered')
        <path {!! $s !!} d="M26 4h12v10l12 16H14l12-16zM12 30h40v4H12zM22 34v6h20v-6"/>@break
    @case('hood-curved')
        <path {!! $s !!} d="M26 4h12v8c0 8 14 10 14 18H12c0-8 14-10 14-18zM12 30h40v4H12zM22 34v6h20v-6"/>@break
    @case('finish-painted')
        <rect x="14" y="6" width="36" height="36" rx="2" {!! $s !!}/><path d="M18 10h28v28H18z" fill="currentColor" opacity=".12"/>@break
    @case('finish-stained')
        <rect x="14" y="6" width="36" height="36" rx="2" {!! $s !!}/><path {!! $s !!} stroke-width="1.2" d="M18 12c8 2 18-2 28 1M18 20c10 3 16-3 28 0M18 28c8-2 18 3 28 0M18 36c10 2 18-2 28 0"/>@break
    @case('finish-mixed')
        <rect x="14" y="6" width="36" height="36" rx="2" {!! $s !!}/><path d="M18 10h28v20H18z" fill="currentColor" opacity=".12"/><path {!! $s !!} stroke-width="1.2" d="M18 34c10 2 18-2 28 0"/>@break
    @case('extend-yes')
        <path {!! $s !!} d="M8 6h48M12 10h40v12H12zM12 24h40v18H12zM32 10v32"/><path {!! $s !!} stroke-dasharray="3 3" d="M12 6v4M52 6v4"/>@break
    @case('extend-no')
        <path {!! $s !!} d="M8 6h48M12 16h40v8H12zM12 26h40v16H12zM32 16v26"/>@break
    @case('door-shaker')
        <rect x="18" y="4" width="28" height="40" rx="1" {!! $s !!}/><rect x="23" y="9" width="18" height="30" {!! $s !!}/>@break
    @case('door-beadboard')
        <rect x="18" y="4" width="28" height="40" rx="1" {!! $s !!}/><rect x="23" y="9" width="18" height="30" {!! $s !!}/><path {!! $s !!} stroke-width="1" d="M27 9v30M32 9v30M37 9v30"/>@break
    @case('door-slab')
        <rect x="18" y="4" width="28" height="40" rx="1" {!! $s !!}/><path {!! $s !!} d="M41 22v6"/>@break
    @case('door-glass')
        <rect x="18" y="4" width="28" height="40" rx="1" {!! $s !!}/><rect x="23" y="9" width="18" height="30" {!! $s !!}/><path {!! $s !!} stroke-width="1" d="M26 14l6-4M26 22l12-8M30 28l8-6"/>@break
    @case('bookcase')
        <rect x="14" y="4" width="36" height="40" {!! $s !!}/><path {!! $s !!} d="M14 14h36M14 24h36M14 32h36M32 32v12"/>@break
    @case('window-seat')
        <rect x="20" y="4" width="24" height="18" {!! $s !!}/><path {!! $s !!} d="M32 4v18M8 30h48v14H8zM8 30v-4h48v4M24 30v14M40 30v14"/>@break
    @case('lockers')
        <path {!! $s !!} d="M8 4h48v40H8zM24 4v26M40 4v26M8 30h48M8 36h48"/><circle cx="16" cy="12" r="1.5" fill="currentColor"/><circle cx="32" cy="12" r="1.5" fill="currentColor"/><circle cx="48" cy="12" r="1.5" fill="currentColor"/>@break
    @case('pantry')
        <rect x="16" y="4" width="32" height="40" {!! $s !!}/><path {!! $s !!} d="M32 4v40M29 22v4M35 22v4"/>@break
    @case('paneling')
        <path {!! $s !!} d="M6 26h52M6 44h52M6 26v18M58 26v18M16 26v18M26 26v18M36 26v18M46 26v18M6 22h52"/>@break
    @case('stairs')
        <path {!! $s !!} d="M8 42h12v-8h10v-8h10v-8h10v-8h8"/><path {!! $s !!} stroke-width="1.2" d="M20 34v8M30 26v8M40 18v8M50 10v8"/>@break
    @case('unsure')
        <circle cx="32" cy="24" r="16" {!! $s !!}/><path {!! $s !!} d="M26 19c0-4 3-6 6-6s6 2 6 6c0 5-6 5-6 10"/><circle cx="32" cy="34" r="1.5" fill="currentColor"/>@break
    @default
        <path {!! $s !!} d="M10 40h44M14 40V14l18-8 18 8v26M26 40V26h12v14"/>
@endswitch
</svg>
