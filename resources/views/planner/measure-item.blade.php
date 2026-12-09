{{-- One measured thing. $cfg from Planner::measureFor, $p part index, $i item index (or "__I__" in the template), $old values --}}
@php($letters = array_combine(array_keys($cfg['fields']), array_slice(['A', 'B', 'C'], 0, count($cfg['fields']))))
<div class="rounded-sm border border-forest/15 bg-linen/50 p-3" data-measure-item>
    <div class="mb-2 flex items-center justify-between">
        <p class="text-sm font-semibold text-forest" data-item-title>{{ $cfg['item'] }}@if($cfg['multiple']) <span data-item-number>{{ is_int($i) ? $i + 1 : '' }}</span>@endif</p>
        @if ($cfg['multiple'])<button type="button" class="text-sm font-semibold text-red-800" data-remove-item @if($i === 0) hidden @endif>Remove</button>@endif
    </div>
    <div class="grid gap-3 sm:grid-cols-{{ count($cfg['fields']) }}">
        @foreach ($cfg['fields'] as $f => $label)
            <div role="group" aria-label="{{ $label }}">
                <p class="mb-1 text-sm font-semibold text-forest"><span class="mr-1 inline-flex h-5 w-5 items-center justify-center rounded-full bg-walnut text-xs text-white">{{ $letters[$f] }}</span>{{ $label }}</p>
                <div class="flex items-center gap-1.5">
                    <input data-name="m[{{ $key }}][{{ $p }}][{{ $i }}][{{ $f }}][ft]" name="m[{{ $key }}][{{ $p }}][{{ $i }}][{{ $f }}][ft]" type="number" inputmode="decimal" min="0" max="200" step="1" value="{{ $old[$f]['ft'] ?? '' }}" class="field !w-[4.5rem] !px-2" aria-label="{{ $label }}, feet"><span class="text-sm">ft</span>
                    <input data-name="m[{{ $key }}][{{ $p }}][{{ $i }}][{{ $f }}][in]" name="m[{{ $key }}][{{ $p }}][{{ $i }}][{{ $f }}][in]" type="number" inputmode="decimal" min="0" max="11.99" step="0.5" value="{{ $old[$f]['in'] ?? '' }}" class="field !w-[4.5rem] !px-2" aria-label="{{ $label }}, inches"><span class="text-sm">in</span>
                </div>
            </div>
        @endforeach
    </div>
</div>
