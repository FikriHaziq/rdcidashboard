{{-- Borang Cadangan Agihan header: back link to the same page the form's Batal button goes to. --}}
<a href="{{ route('dana-ru.cadangan-agihan.index', ["year"=>$year,"type"=>getPlanType($plan->type),"plan_id"=>$plan->id]) }}" class="dd-back-link"><i data-feather="arrow-left" class="w-4 h-4"></i> Kembali</a>
