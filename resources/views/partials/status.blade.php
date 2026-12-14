@php($colors = ['pending'=>'warning','approved'=>'success','rejected'=>'danger'])
<span class="badge rounded-pill text-bg-{{ $colors[$status] ?? 'secondary' }} px-3 py-2">{{ ucfirst($status) }}</span>
