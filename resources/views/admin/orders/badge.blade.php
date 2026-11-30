@php($cls = ['beklemede' => 'bg-amber-100 text-amber-800', 'hazirlaniyor' => 'bg-blue-100 text-blue-800', 'kargoda' => 'bg-indigo-100 text-indigo-800', 'teslim_edildi' => 'bg-emerald-100 text-emerald-800', 'iptal' => 'bg-red-100 text-red-700'][$order->status] ?? 'bg-tas-100')
<span class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-xs font-semibold {{ $cls }}">{{ $order->statusLabel() }}</span>
@if($order->is_demo)<span class="ml-1 inline-flex rounded px-1.5 py-0.5 text-[10px] font-bold bg-tas-100 text-tas-700">DEMO</span>@endif
