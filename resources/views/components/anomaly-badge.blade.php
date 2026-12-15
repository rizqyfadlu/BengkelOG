@props([
    'anomalies' => [],
])

@if(!empty($anomalies))
    <div class="mt-1 flex flex-wrap gap-1.5">
        @foreach($anomalies as $anomaly)
            @if(($anomaly['severity'] ?? 'medium') === 'high')
                <span class="inline-flex items-center gap-1 rounded-full border border-danger-line bg-danger-soft px-2 py-0.5 text-[11px] font-semibold text-danger">
                    <span class="h-1.5 w-1.5 rounded-full bg-danger"></span>
                    {{ $anomaly['label'] }}
                </span>
            @else
                <span class="inline-flex items-center gap-1 rounded-full border border-amber/30 bg-amber-soft px-2 py-0.5 text-[11px] font-semibold text-amber-dark">
                    <span class="h-1.5 w-1.5 rounded-full bg-amber"></span>
                    {{ $anomaly['label'] }}
                </span>
            @endif
        @endforeach
    </div>
@endif
