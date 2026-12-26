@props(['href', 'icon', 'active' => false])

<a href="{{ $href }}"
   title="{{ trim(strip_tags((string) $slot)) }}"
   :class="collapsed && 'lg:justify-center'"
   @class([
       'flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium border-l-2 transition-colors duration-150',
       'bg-soc-primary/10 text-soc-primary border-soc-primary' => $active,
       'text-soc-muted border-transparent hover:bg-white/5 hover:text-soc-text' => ! $active,
   ])>
    <x-icon :name="$icon" class="w-5 h-5 shrink-0" />
    <span :class="collapsed && 'lg:hidden'" class="truncate">{{ $slot }}</span>
</a>